<?php
namespace App\Http\Controllers;

use App\Models\{Topic, Reply};
use Illuminate\Http\Request;

class ReplyController extends Controller
{
    public function store(Request $request, Topic $topic)
    {
        abort_unless($topic->visible, 404);
        if ($topic->locked) return back()->with('success','Модератор закрыл обсуждение.');
        $data = $request->validate(['body'=>'required|string|min:2|max:3000']);
        $reply = $topic->replies()->create($data + ['user_id'=>auth()->id()]);
        $page = (int)ceil($topic->publishedReplies()->count()/20);
        return redirect(route('topics.show', ['topic'=>$topic, 'page'=>$page]).'#reply-'.$reply->id);
    }

    public function like(Reply $reply)
    {
        abort_unless($reply->visible && $reply->topic->visible, 404);
        abort_if(auth()->id() == $reply->user_id, 403);
        $result = $reply->likes()->toggle([auth()->id()]);
        if (request()->expectsJson()) {
            return response()->json(['active'=>!empty($result['attached']), 'count'=>$reply->likes()->count()]);
        }
        return back();
    }
}
