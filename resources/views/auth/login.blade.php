@extends('layouts.app')

@section('content')
<main class="auth">
    <section class="auth-card">
        <h1>Login Petugas</h1>
        <p>Masuk untuk mengelola barang inventaris laboratorium milik akun Anda.</p>
        <br>
        @include('partials.flash')
        <form method="post" action="{{ route('login') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>
            <button class="btn primary" type="submit">Login</button>
            <a class="btn ghost" href="{{ route('register') }}">Buat akun baru</a>
        </form>
    </section>
</main>
@endsection
