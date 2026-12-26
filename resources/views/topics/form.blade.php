@extends('layout')
@section('title',$topic->exists ? 'Редактировать тему':'Создать тему')
@section('content')
@php($cancel=$topic->exists ? route('topics.show',$topic):'/')
<div class="narrow">
<a class="back" href="{{ $cancel }}"><x-icon name="arrow-left"/> Назад</a>
<div class="panel pad">
    <h1>@yield('title')</h1>
    <p class="lead">Один вопрос — одна тема. Пример на английском поможет другим участникам дать точный ответ.</p>
    <form class="form" method="post" action="{{ $topic->exists ? route('topics.update',$topic) : route('topics.store') }}">
        @csrf
        @if($topic->exists) @method('PUT') @endif
        <label for="category">Раздел</label>
        <select name="category" id="category" required>
            <option value="">Выберите раздел</option>
            @foreach(App\Models\Topic::CATEGORIES as $key=>$name)
            <option value="{{ $key }}" @selected(old('category',$topic->category ?? request('section'))===$key)>{{ $name }}</option>
            @endforeach
        </select>
        @error('category')<p class="error">{{ $message }}</p>@enderror
        <label for="title">Заголовок</label>
        <input id="title" name="title" value="{{ old('title',$topic->title) }}" required minlength="6" maxlength="140" placeholder="Например, когда использовать since и for?">
        @error('title')<p class="error">{{ $message }}</p>@enderror
        <label for="body">Текст темы</label>
        <textarea name="body" id="body" required rows="6" minlength="10" maxlength="5000" placeholder="Опишите ситуацию и уточните, что вызывает вопросы…">{{ old('body',$topic->body) }}</textarea>
        @error('body')<p class="error">{{ $message }}</p>@enderror
        <div class="actions"><button type="submit" class="btn">{{ $topic->exists ? 'Сохранить изменения' : 'Опубликовать тему' }}</button><a href="{{ $cancel }}">Отмена</a></div>
    </form>
</div>
</div>
@endsection
