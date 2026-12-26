<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Форум английского языка') · Kirill English</title>
<link rel="icon" href="/assets/logo.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/styles.css">
<script defer src="/assets/app.js"></script>
</head>
<body>
<header class="top">
<div class="wrap bar">
    <a class="brand" href="/"><img src="/assets/logo.svg" width="39" height="39" alt="">Kirill English</a>
    <nav id="nav" aria-label="Основное меню">
        <a @if(request()->is('/') || request()->is('topics/*')) aria-current="page" @endif href="/">Форум</a>
        <a @if(request()->is('bookmarks')) aria-current="page" @endif href="/bookmarks">Закладки</a>
        <a @if(request()->is('rules')) aria-current="page" @endif href="/rules">Правила</a>
    </nav>
    <form class="search" role="search" action="/" method="get">
        <button aria-label="Найти"><x-icon name="search"/></button>
        <input type="search" aria-label="Поиск по форуму" placeholder="Поиск по форуму" name="q" maxlength="100" value="{{ $q ?? '' }}">
    </form>
    <div class="auth">
    @auth
        <a href="/account" class="user-link"><x-avatar :user="auth()->user()"/>Мой кабинет</a>
        <form action="/logout" method="post">@csrf<button class="subtle" aria-label="Выйти" title="Выйти"><x-icon name="log-out"/></button></form>
    @else
        <a class="login" href="/login">Вход</a>
        <a class="btn small" href="/register">Регистрация</a>
    @endauth
    </div>
    <button id="menu" aria-label="Меню" aria-controls="nav" aria-expanded="false"><x-icon name="menu"/></button>
</div>
</header>
<main class="wrap">
    @if(session('success'))<div role="status" class="notice"><x-icon name="circle-check"/>{{ session('success') }}</div>@endif
    @yield('content')
</main>
<footer class="wrap"><span>© {{ date('Y') }} Kirill English</span><a href="/rules">Правила форума</a><a href="/admin">Администрирование</a></footer>
<div class="toast" role="status" hidden></div>
</body></html>
