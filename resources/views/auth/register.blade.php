@extends('layouts.app')

@section('title', 'Register - Pempek86')

@section('content')
<div class="container auth-wrap">
    <div class="auth-card wide">
        <div class="mb-4">
            <h1 class="h3 mt-3 mb-1">Daftar</h1>
            <p class="text-muted mb-0">Akun diperlukan sebelum checkout pesanan.</p>
        </div>
        <form method="POST" action="{{ route('register.store') }}" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label class="form-label">Nama</label>
                <input class="form-control" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">No. HP</label>
                <input class="form-control" name="phone" value="{{ old('phone') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="password" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Konfirmasi Password</label>
                <input class="form-control" type="password" name="password_confirmation" required>
            </div>
            <div class="col-12">
                <button class="btn btn-orange w-100" type="submit" data-loading="Membuat akun...">Daftar</button>
            </div>
        </form>
        <p class="text-center mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
    </div>
</div>
@endsection
