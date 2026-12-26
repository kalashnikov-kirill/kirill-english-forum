@extends('layout')
@section('content')
@php
$sections=App\Models\Topic::CATEGORIES;
$params = compact('section','sort','q');
$filter = fn($data)=>url('/').'?'.http_build_query(array_filter(array_merge($params, $data),fn($v)=>$v!==null && $v!=='')) . '#feed';
@endphp
<section class="hero">
    <div>
        <h1>Форум английского языка</h1>
        <p>Задавайте вопросы, делитесь опытом и учите английский вместе.</p>
        <a class="btn" href="{{ route('topics.create', array_filter(['section'=>$section])) }}"><x-icon name="plus"/>Создать тему</a>
    </div>
    <img src="/assets/london.svg" alt="" class="skyline">
</section>
<div class="columns" id="feed">
    <aside>
        <section class="panel sections">
            <h2>Разделы</h2>
            <div class="section-items">
                <a class="all" href="{{ $filter(['section'=>null]) }}" @if(!$section) aria-current="true" @endif><x-icon name="layout-grid"/>Все темы <span>{{ $counts->sum() }}</span></a>
                @foreach($sections as $slug=>$label)
                <a class="{{ $slug }}" href="{{ $filter(['section'=>$slug]) }}" @if($section===$slug) aria-current="true" @endif>
                    <x-icon :name="App\Models\Topic::ICONS[$slug]"/>{{ $label }} <span>{{ $counts[$slug] ?? 0 }}</span>
                </a>
                @endforeach
            </div>
        </section>
        <section class="panel stats">
            <h2>Статистика форума</h2>
            <p>Участники <b>{{ $members }}</b></p>
            <p>Темы <b>{{ $counts->sum() }}</b></p>
            <p>Ответы <b>{{ $answers }}</b></p>
        </section>
    </aside>
    <section class="panel discussion">
        <div class="feedtop"><h2>{{ $sections[$section] ?? 'Обсуждения' }}</h2>
            <nav aria-label="Фильтр тем" class="tabs">
            @foreach(['new'=>'Новые','popular'=>'Популярные','unanswered'=>'Без ответов'] as $value=>$label)
                <a href="{{ $filter(['sort'=>$value]) }}" @if($sort===$value) aria-current="true" @endif>{{ $label }}</a>
            @endforeach
            </nav>
        </div>
        @if($q!=='')
        <div class="result">Поиск по запросу «{{ $q }}» · {{ $topics->total() }} <a href="{{ $filter(['q'=>null]) }}" aria-label="Очистить поиск"><x-icon name="x"/></a></div>
        @endif
        @include('parts.rows',['empty'=>'По этим условиям тем пока нет. Попробуйте другой запрос или создайте обсуждение.'])
    </section>
</div>
@endsection
