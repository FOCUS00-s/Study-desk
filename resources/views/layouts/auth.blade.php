<!doctype html>
<html lang="kk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="StudyDeck студенттің тапсырмалары мен оқу уақытын жоспарлайды.">
    <meta name="theme-color" content="#f5f7f2">
    <title>@yield('title') — StudyDeck</title>
    <link rel="icon" href="{{ asset('assets/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="auth-body">
<a class="skip-link" href="#auth-main">Мазмұнға өту</a>
<header class="auth-header">
    <a class="brand" href="{{ route('home') }}"><span class="brand-icon">{!! icon('logo', 23) !!}</span><span><strong>StudyDeck</strong><small>Студенттің оқу жоспарлағышы</small></span></a>
    <nav class="auth-nav" aria-label="Негізгі мәзір">
        <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Басты бет</a>
        <a href="{{ route('login') }}" @if(request()->routeIs('login')) aria-current="page" @endif>Кіру</a>
        <a class="button button--primary" href="{{ route('register') }}" @if(request()->routeIs('register')) aria-current="page" @endif>Тіркелу</a>
    </nav>
</header>
<main id="auth-main" class="auth-main">@yield('content')</main>
</body>
</html>
