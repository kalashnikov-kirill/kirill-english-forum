<div class="forum-dashboard">
    <div class="forum-counts">
        @foreach([
            ['Темы', $topics, 'topics', 'fa-comments-o'],
            ['Ответы', $replies, 'replies', 'fa-reply'],
            ['Участники', $participants, 'database', 'fa-users'],
        ] as [$label, $count, $path, $icon])
            <a href="{{ admin_url($path) }}" class="forum-count">
                <i class="fa {{ $icon }}" aria-hidden="true"></i>
                <span>{{ $label }}<strong>{{ $count }}</strong></span>
                <i class="fa fa-angle-right" aria-hidden="true"></i>
            </a>
        @endforeach
    </div>

    <div class="forum-links">
        <a class="btn btn-primary" href="{{ admin_url('topics/create') }}"><i class="fa fa-plus"></i> Создать тему</a>
        <a class="btn btn-default" href="{{ admin_url('database') }}" data-pjax="0"><i class="fa fa-database"></i> База данных</a>
        <a class="btn btn-default" href="/" target="_blank" rel="noopener" data-pjax="0">Открыть форум &nbsp;<i class="fa fa-external-link"></i></a>
    </div>

    <div class="forum-lists">
        @foreach([['Новые темы', 'topics', $latestTopics], ['Последние ответы', 'replies', $latestReplies]] as [$label, $path, $list])
            <section class="forum-list">
                <h2>{{ $label }}</h2>
                @forelse($list as $item)
                    <div class="forum-entry">
                        <div>
                            <a class="forum-subject" href="{{ admin_url($path.'/'.$item->id) }}">
                                {{ \Illuminate\Support\Str::limit($path === 'topics' ? $item->title : $item->body, 90) }}
                            </a>
                            @if($path === 'replies')
                                <small>{{ \Illuminate\Support\Str::limit($item->topic->title, 62) }}</small>
                            @endif
                            <small>
                                {{ $item->user->name }} · {{ $item->created_at->format('d.m.Y H:i') }}
                                @if(!$item->visible)<b> · Скрыто</b>
                                @elseif($path === 'replies' && !$item->topic->visible)<b> · Тема скрыта</b>@endif
                                @if($path === 'topics' && $item->locked)<b> · Закрыто</b>@endif
                                @if($path === 'topics' && $item->pinned)<b> · Закреплено</b>@endif
                            </small>
                        </div>
                        <a class="forum-edit" aria-label="Изменить запись №{{ $item->id }}" title="Изменить" href="{{ admin_url($path.'/'.$item->id.'/edit') }}"><i class="fa fa-pencil"></i></a>
                    </div>
                @empty
                    <p class="forum-entry">Записей пока нет.</p>
                @endforelse
            </section>
        @endforeach
    </div>

    <p class="forum-versions">
        <strong>Laravel {{ app()->version() }}</strong> ·
        Laravel UI {{ \Composer\InstalledVersions::getPrettyVersion('laravel/ui') }} ·
        Laravel-admin {{ \Composer\InstalledVersions::getPrettyVersion('encore/laravel-admin') }} ·
        PHP {{ PHP_VERSION }} · {{ strtoupper(\Illuminate\Support\Facades\DB::connection()->getDriverName()) }}
    </p>
</div>
