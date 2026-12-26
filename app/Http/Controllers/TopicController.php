<?php
namespace App\Http\Controllers;

use App\Models\{Topic, Reply, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TopicController extends Controller
{
    public function index(Request $request)
    {
        $section = $request->input('section');
        $sort = $request->input('sort', 'new');
        $q = mb_substr(trim((string)$request->string('q')), 0, 100);
        abort_unless(!$section || in_array($section, array_keys(Topic::CATEGORIES), true), 404);
        abort_unless(in_array($sort, ['new','popular','unanswered'], true), 404);

        $list = Topic::listed();
        if ($section) $list->where('category', $section);
        if ($q !== '') $list->matching($q);
        if ($sort === 'unanswered') $list->doesntHave('publishedReplies');
        if ($sort === 'popular') {
            $list->orderByDesc('published_replies_count')->orderByDesc('views');
        } else {
            $list->orderByDesc('pinned');
        }
        $topics = $list->latest()->orderByDesc('id')->paginate(10)->withQueryString();
        $counts = Topic::where('visible',true)->selectRaw('category, COUNT(*) AS n')->groupBy('category')->pluck('n','category');
        $members = User::count();
        $answers = Reply::where('visible',true)->whereHas('topic', fn($q)=>$q->where('visible',true))->count();
        return view('home', compact('topics','section','sort','q','counts','members','answers'));
    }

    public function show(Topic $topic)
    {
        abort_unless($topic->visible, 404);
        $topic->increment('views');
        $topic->load('user');
        $topic->saved = auth()->check() && $topic->savers()->where('users.id', auth()->id())->exists();
        $list = $topic->publishedReplies()->with('user')->withCount('likes')->orderBy('id');
        if (auth()->check()) {
            $list->withExists(['likes as liked'=>fn($q)=>$q->where('users.id', auth()->id())]);
        }
        $replies = $list->paginate(20);
        return view('topics.show', compact('topic','replies'));
    }

    public function bookmarks()
    {
        $topics = Topic::listed()->whereHas('savers', fn($q)=>$q->where('users.id',auth()->id()))->latest()->paginate(10);
        return view('bookmarks', compact('topics'));
    }

    public function bookmark(Topic $topic)
    {
        abort_unless($topic->visible, 404);
        $result = $topic->savers()->toggle([auth()->id()]);
        if (request()->expectsJson()) return response()->json(['active'=>!empty($result['attached'])]);
        return back()->with('success', $result['attached'] ? 'Тема в закладках.' : 'Тема удалена из закладок.');
    }

    public function account()
    {
        $topics = Topic::listed()->where('user_id',auth()->id())->latest()->paginate(8, ['*'], 'page')->withQueryString();
        $replies = Reply::with('topic')->where('user_id',auth()->id())->where('visible',true)
            ->whereHas('topic',fn($q)=>$q->where('visible',true))->latest()->paginate(8, ['*'], 'answers')->withQueryString();
        return view('account',compact('topics','replies'));
    }

    public function create()
    {
        return view('topics.form', ['topic'=>new Topic]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'=>'required|string|min:6|max:140',
            'category'=>['required',Rule::in(array_keys(Topic::CATEGORIES))],
            'body'=>'required|string|min:10|max:5000',
        ]);
    }

    public function store(Request $request)
    {
        $topic = Topic::create($this->validated($request) + ['user_id'=>auth()->id()]);
        return to_route('topics.show', $topic)->with('success', 'Тема опубликована.');
    }

    private function checkAuthor(Topic $topic): void
    {
        abort_unless($topic->visible && !$topic->locked && $topic->user_id == auth()->id(), 403);
    }

    public function edit(Topic $topic)
    {
        $this->checkAuthor($topic);
        return view('topics.form', compact('topic'));
    }

    public function update(Request $request, Topic $topic)
    {
        $this->checkAuthor($topic);
        $topic->update($this->validated($request));
        return to_route('topics.show', $topic)->with('success', 'Изменения сохранены.');
    }
}
