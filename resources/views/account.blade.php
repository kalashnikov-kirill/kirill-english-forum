@extends('layout')
@section('title','Мой кабинет')
@section('content')
<div class="narrow">
    <a class="back" href="/"><x-icon name="arrow-left"/>К обсуждениям</a>
    <div class="panel profile pad">
        <div class="byline"><x-avatar :user="auth()->user()"/><div><h1>{{ auth()->user()->name }}</h1><p>{{ auth()->user()->email }}</p></div></div>
        <div class="actions"><a class="btn small" href="/topics/create"><x-icon name="plus"/>Создать тему</a><a class="inline-link" href="/bookmarks"><x-icon name="bookmark"/> Закладки</a></div>
    </div>
    <h2 class="heading">Мои темы <span>{{ $topics->total() }}</span></h2>
    <div class="panel">@include('parts.rows',['empty'=>'У вас пока нет опубликованных тем.'])</div>
    <h2 class="heading" id="answers">Мои ответы <span>{{ $replies->total() }}</span></h2>
    <div class="panel">
        @forelse($replies as $reply)
        <article class="response">
            <h3><a href="{{ route('topics.show',$reply->topic) }}">{{ $reply->topic->title }}</a></h3>
            <p class="post">{{ Str::limit($reply->body,200) }}</p>
            <p class="meta">{{ $reply->created_at->diffForHumans() }}</p>
        </article>
        @empty
        <p class="empty">Здесь появятся ваши ответы в открытых для просмотра темах.</p>
        @endforelse
        @include('parts.pages',['pager'=>$replies,'anchor'=>'answers'])
    </div>
</div>
@endsection
