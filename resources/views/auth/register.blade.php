@extends('layouts.app')

@section('content')
<main class="auth">
    <section class="auth-card">
        <h1>Register Petugas</h1>
        <p>Buat akun petugas laboratorium untuk mencatat inventaris sendiri.</p>
        <br>
        @include('partials.flash')
        <form method="post" action="{{ route('register') }}">
            @csrf
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" value="{{ old('name') }}" maxlength="100" required autofocus>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="100" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>
            <div class="field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required>
            </div>
            <button class="btn primary" type="submit">Register</button>
            <a class="btn ghost" href="{{ route('login') }}">Sudah punya akun</a>
        </form>
    </section>
</main>
@endsection
