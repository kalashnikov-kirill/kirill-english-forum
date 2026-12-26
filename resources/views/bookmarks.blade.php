@extends('layout')
@section('title','Закладки')
@section('content')
<div class="narrow">
    <a class="back" href="/"><x-icon name="arrow-left"/>К обсуждениям</a>
    <section class="panel">
        <div class="feedtop"><h1>Закладки</h1><x-icon name="bookmark"/></div>
        @include('parts.rows',['empty'=>'Ваши закладки появятся здесь. Нажмите на значок закладки справа от названия темы.'])
    </section>
</div>
@endsection
