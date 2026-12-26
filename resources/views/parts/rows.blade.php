@forelse($topics as $topic)
<article class="row">
    <x-avatar :user="$topic->user"/>
    <div class="summary">
        <h3>
            @if($topic->pinned)<span class="pin" title="Закреплено" aria-label="Закреплено"><x-icon name="pin"/></span>@endif
            @if($topic->locked)<span title="Обсуждение закрыто"><x-icon name="lock-keyhole"/></span>@endif
            <a href="{{ route('topics.show',$topic) }}">{{ $topic->title }}</a>
        </h3>
        <div class="meta">
            <a class="tag {{ $topic->category }}" href="/?section={{ $topic->category }}#feed">{{ App\Models\Topic::CATEGORIES[$topic->category] }}</a>
            <span>{{ $topic->user->name }}</span>
            <time datetime="{{ $topic->created_at->toAtomString() }}">{{ $topic->created_at->diffForHumans() }}</time>
        </div>
    </div>
    <div class="figures">
        <span title="Ответы"><x-icon name="message-circle"/>{{ $topic->published_replies_count }}</span>
        <span title="Просмотры"><x-icon name="eye"/>{{ $topic->views }}</span>
    </div>
    @include('parts.bookmark')
</article>
@empty
<div class="empty"><x-icon name="inbox"/><p>{{ $empty }}</p><a href="/">Все обсуждения</a></div>
@endforelse
@include('parts.pages', ['pager'=>$topics,'anchor'=>request()->is('/')?'feed':''])
