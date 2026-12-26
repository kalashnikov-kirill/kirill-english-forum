@extends('layout')
@section('title',$topic->title)
@section('content')
<div class="narrow">
    <a class="back" href="/?section={{ $topic->category }}#feed"><x-icon name="arrow-left"/> {{ App\Models\Topic::CATEGORIES[$topic->category] }}</a>
    <article class="panel pad">
        <div class="between">
            <div class="byline"><x-avatar :user="$topic->user"/>
                <div><strong>{{ $topic->user->name }}</strong><div class="meta">{{ $topic->created_at->diffForHumans() }} · <span><x-icon name="eye"/> {{ $topic->views }}</span></div></div>
            </div>
            @include('parts.bookmark')
        </div>
        <h1 class="question">{{ $topic->title }}</h1>
        <p class="post">{{ $topic->body }}</p>
        <div class="actions">
            @if($topic->locked)
                <span><x-icon name="lock-keyhole"/> Обсуждение закрыто модератором</span>
            @else
                <a class="btn small" href="#answer"><x-icon name="message-circle"/>Ответить</a>
                @if(auth()->id() == $topic->user_id)
                    <a class="inline-link" href="{{ route('topics.edit',$topic) }}"><x-icon name="pencil"/> Изменить</a>
                @endif
            @endif
        </div>
    </article>
    <h2 class="heading" id="answers">Ответы <span>{{ $replies->total() }}</span></h2>
    <section class="panel">
    @forelse($replies as $reply)
        <article class="response" id="reply-{{ $reply->id }}">
            <div class="between">
                <div class="byline">
                    <x-avatar :user="$reply->user"/>
                    <div><strong>{{ $reply->user->name }}</strong>
                    @if($reply->user_id == $topic->user_id)<span class="tag speaking">Автор темы</span>@endif
                    <div class="meta">{{ $reply->created_at->diffForHumans() }}</div></div>
                </div>
                @if(auth()->check() && $reply->user_id != auth()->id())
                <form method="post" action="{{ route('like',$reply) }}" data-toggle="like">@csrf
                    <button class="like" title="Полезный ответ" aria-label="Полезный ответ" aria-pressed="{{ $reply->liked?'true':'false' }}"><x-icon name="thumbs-up"/><span>{{ $reply->likes_count }}</span></button>
                </form>
                @else
                    <span class="like" title="Отметки участников"><x-icon name="thumbs-up"/>{{ $reply->likes_count }}</span>
                @endif
            </div>
            <p class="post">{{ $reply->body }}</p>
        </article>
    @empty
        <p class="empty">{{ $topic->locked ? 'В этой теме нет ответов.' : 'Пока никто не ответил. Поделитесь своим опытом первым.' }}</p>
    @endforelse
    @include('parts.pages',['pager'=>$replies,'anchor'=>'answers'])
    </section>
    @unless($topic->locked)
    <section id="answer" class="panel pad">
        @auth
        <form class="form" method="post" action="{{ route('reply',$topic) }}">@csrf
            <label for="body">Ваш ответ</label>
            <textarea name="body" id="body" rows="4" placeholder="Напишите ответ или приведите пример…" required minlength="2" maxlength="3000">{{ old('body') }}</textarea>
            @error('body')<p class="error" role="alert">{{ $message }}</p>@enderror
            <button type="submit" class="btn"><x-icon name="send"/>Отправить ответ</button>
        </form>
        @else
            <h2>Присоединяйтесь к обсуждению</h2>
            <div class="actions"><a href="{{ route('login',['topic'=>$topic->id]) }}" class="btn small">Войти</a><a href="{{ route('register',['topic'=>$topic->id]) }}" class="inline-link">Зарегистрироваться</a></div>
        @endauth
    </section>
    @endunless
</div>
@endsection
