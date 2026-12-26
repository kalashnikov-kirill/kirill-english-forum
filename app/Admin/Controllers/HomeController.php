<?php

namespace App\Admin\Controllers;

use App\Http\Controllers\Controller;
use App\Models\{Reply, Topic, User};
use Encore\Admin\Layout\Content;

class HomeController extends Controller
{
    public function index(Content $content)
    {
        return $content->title('Обзор форума')->description('Kirill English')
            ->body(view('admin.dashboard', [
                'topics' => Topic::count(),
                'replies' => Reply::count(),
                'participants' => User::count(),
                'latestTopics' => Topic::with('user')->latest()->orderByDesc('id')->limit(5)->get(),
                'latestReplies' => Reply::with(['user', 'topic'])->latest()->orderByDesc('id')->limit(5)->get(),
            ]));
    }
}
