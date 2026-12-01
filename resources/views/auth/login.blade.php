@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <section class="auth-panel">
        <h1>Masuk ke akun Anda</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <small style="color: #a13d2a;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            <button type="submit" class="button button-primary wide">Masuk</button>
        </form>

        <p style="margin-top: 18px; color: var(--muted); text-align: center;">
            Belum punya akun? <a href="{{ route('register') }}" style="color: var(--primary); font-weight: 700;">Daftar sekarang</a>
        </p>
    </section>
@endsection
