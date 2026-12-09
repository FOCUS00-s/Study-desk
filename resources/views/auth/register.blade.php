@extends('layouts.auth')
@section('title', 'Тіркелу')
@section('content')
<div class="auth-card">
    <aside class="auth-visual"><div><span class="brand-icon">{!! icon('logo', 27) !!}</span><h2>Өз оқу<br>жоспарыңды құр.</h2><p>Тіркеліп, тапсырмаларыңды өз аккаунтыңда басқар.</p></div></aside>
    <section class="auth-form-section">
        <h1>Тіркелу</h1><p class="auth-intro">StudyDeck жеке кабинетіңді аш.</p>
        <form method="post" action="{{ route('register') }}" class="auth-form">
            @csrf
            <div class="field"><label for="name">Атыңыз</label><input id="name" name="name" type="text" autocomplete="name" required maxlength="100" value="{{ old('name') }}" placeholder="Аты-жөніңіз" @error('name') aria-invalid="true" aria-describedby="error-name" @enderror>@error('name')<span class="field-error" id="error-name" role="alert">{{ $message }}</span>@enderror</div>
            <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="username" required maxlength="255" value="{{ old('email') }}" placeholder="student@example.com" @error('email') aria-invalid="true" aria-describedby="error-email" @enderror>@error('email')<span class="field-error" id="error-email" role="alert">{{ $message }}</span>@enderror</div>
            <div class="field"><label for="password">Құпиясөз</label><input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" maxlength="72" aria-describedby="password-help @error('password') error-password @enderror" @error('password') aria-invalid="true" @enderror><small id="password-help" class="field-hint">Кемінде 8 таңба</small>@error('password')<span class="field-error" id="error-password" role="alert">{{ $message }}</span>@enderror</div>
            <div class="field"><label for="password_confirmation">Құпиясөзді қайталау</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8" maxlength="72"></div>
            <button class="button button--primary" type="submit">Аккаунт ашу {!! icon('arrow', 18) !!}</button>
        </form>
        <p class="auth-switch">Аккаунтың бар ма? <a href="{{ route('login') }}">Кіру</a></p>
    </section>
</div>
@endsection
