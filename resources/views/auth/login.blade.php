@extends('layouts.app')

@section('title', 'Login - Pempek86')

@section('content')
<div class="container auth-wrap">
    <div class="auth-card">
        <div class="mb-4">
            <h1 class="h3 mt-3 mb-1">Masuk</h1>
            <p class="text-muted mb-0">Masuk untuk melanjutkan pemesanan</p>
        </div>
        <form method="POST" action="{{ route('login.store') }}" class="vstack gap-3">
            @csrf
            <div>
                <label class="form-label">Email/No.Hp</label>
                <input class="form-control" type="text" name="login" value="{{ old('email') }}" required autofocus>
            </div>
            <div>
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="password" required>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-orange w-100" type="submit" data-loading="Masuk...">Login</button>
        </form>
        <p class="text-center mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
</div>
@endsection
