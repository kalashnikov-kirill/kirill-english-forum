<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Topic extends Model
{
    const CATEGORIES = [
        'grammar'=>'Грамматика', 'vocabulary'=>'Слова и фразы',
        'speaking'=>'Разговорная речь', 'pronunciation'=>'Произношение',
        'exams'=>'Экзамены', 'lounge'=>'Общение',
    ];
    const ICONS = [
        'grammar'=>'book-open', 'vocabulary'=>'languages', 'speaking'=>'messages-square',
        'pronunciation'=>'mic', 'exams'=>'graduation-cap', 'lounge'=>'coffee',
    ];
    protected $fillable = ['title','body','category','user_id','locked','pinned','visible','views'];
    protected $casts = ['visible'=>'boolean','locked'=>'boolean','pinned'=>'boolean'];
    public function user() { return $this->belongsTo(User::class); }
    public function replies() { return $this->hasMany(Reply::class); }
    public function publishedReplies() { return $this->replies()->where('visible', true); }
    public function savers() { return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps(); }

    public function scopeListed($query)
    {
        $query->where('visible', true)->with('user')->withCount('publishedReplies');
        if (auth()->check()) {
            $query->withExists(['savers as saved'=>fn($q)=>$q->where('users.id', auth()->id())]);
        }
    }

    public function scopeMatching($query, string $text)
    {
        // SQLite по умолчанию приводит к нижнему регистру только ASCII.
        $lower = 'LOWER';
        if (DB::getDriverName() === 'sqlite') {
            DB::connection()->getPdo()->sqliteCreateFunction('unicode_lower', fn($s)=>mb_strtolower($s), 1);
            $lower = 'unicode_lower';
        }
        $query->where(function ($sub) use ($lower, $text) {
            foreach (['title','body'] as $column) {
                $sub->orWhereRaw("INSTR($lower($column), ?) > 0", [mb_strtolower($text)]);
            }
        });
    }
}
