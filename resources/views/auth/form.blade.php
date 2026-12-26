@php
$intent=session('url.intended','');
$hint=str_contains($intent,'topics/create')?'Чтобы создать тему, войдите или зарегистрируйтесь.':(str_contains($intent,'bookmarks')?'Войдите, чтобы открыть свои закладки.':'Войдите, чтобы отвечать в обсуждениях и сохранять темы.');
@endphp
<div class="authcard panel">
    <img class="authart" src="/assets/london.svg" alt="">
    <div class="pad">
        <h1>{{ $new?'Регистрация':'Вход на форум' }}</h1>
        <p class="lead">{{ $new?'Выберите имя, которое увидят участники форума.':$hint }}</p>
        <form class="form" method="post" action="{{ $new?'/register':'/login' }}">@csrf
            @if($new)
                <label for="name">Имя на форуме</label>
                <input id="name" name="name" maxlength="50" value="{{ old('name') }}" autocomplete="name" required>
                @error('name')<p class="error">{{ $message }}</p>@enderror
            @endif
            <label for="email">Электронная почта</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
            @error('email')<p class="error">{{ $message }}</p>@enderror
            <label for="password">Пароль</label>
            <input id="password" type="password" name="password" autocomplete="{{ $new?'new-password':'current-password' }}" required @if($new) minlength="8" placeholder="Не меньше 8 символов" @endif>
            @error('password')<p class="error">{{ $message }}</p>@enderror
            @if($new)
                <label for="confirm">Повторите пароль</label>
                <input id="confirm" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required>
            @endif
            <button class="btn">{{ $new?'Зарегистрироваться':'Войти' }}</button>
            @if($new)<p>Уже есть аккаунт? <a href="/login">Войти</a></p>
            @else<p>Нет аккаунта? <a href="/register">Зарегистрироваться</a></p>@endif
        </form>
    </div>
</div>
