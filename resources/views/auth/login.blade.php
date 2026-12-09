@extends('layouts.auth')
@section('title', 'Кіру')
@section('content')
<div class="auth-card">
    <aside class="auth-visual"><div><span class="brand-icon">{!! icon('logo', 27) !!}</span><h2>Жоспарыңа<br>қайта орал.</h2><p>Тапсырмаларың мен дедлайндарың жеке кабинетте сақтаулы.</p></div></aside>
    <section class="auth-form-section">
        <h1>Кіру</h1><p class="auth-intro">Жеке кабинетке кіру үшін деректеріңді енгіз.</p>
        <form method="post" action="{{ route('login') }}" class="auth-form">
            @csrf
            <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="username" required maxlength="255" value="{{ old('email') }}" placeholder="student@example.com" @error('email') aria-invalid="true" aria-describedby="error-email" @enderror>@error('email')<span class="field-error" id="error-email" role="alert">{{ $message }}</span>@enderror</div>
            <div class="field"><label for="password">Құпиясөз</label><input id="password" name="password" type="password" autocomplete="current-password" required maxlength="255" @error('password') aria-invalid="true" aria-describedby="error-password" @enderror>@error('password')<span class="field-error" id="error-password" role="alert">{{ $message }}</span>@enderror</div>
            <label class="remember"><input type="checkbox" name="remember" value="1" @checked(old('remember'))>Мені есте сақтау</label>
            <button class="button button--primary" type="submit">Кіру {!! icon('arrow', 18) !!}</button>
        </form>
        <p class="auth-switch">Аккаунтың жоқ па? <a href="{{ route('register') }}">Тіркелу</a></p>
    </section>
</div>
@endsection
