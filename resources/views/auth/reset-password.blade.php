@extends('layouts.auth')
@section('title', 'Reset Password')
@section('content')
    <div class="auth-header">
        <div class="auth-header-icon"><i class="fas fa-lock"></i></div>
        <h3>Reset Password</h3>
        <p>Masukkan password baru Anda</p>
    </div>
    <form method="POST" action="{{ route('password.store') }}" class="auth-form">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="mb-2">
            <label for="email" class="form-label">Email</label>
            <div class="input-icon-wrap">
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $email) }}" required>
                <i class="fas fa-envelope"></i>
            </div>
        </div>
        <div class="mb-2">
            <label for="password" class="form-label">Password Baru</label>
            <div class="input-icon-wrap">
                <input type="password" class="form-control" id="password" name="password" required>
                <i class="fas fa-lock"></i>
            </div>
        </div>
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <div class="input-icon-wrap">
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                <i class="fas fa-shield-halved"></i>
            </div>
        </div>
        <button type="submit" class="btn btn-auth">Reset Password</button>
    </form>
@endsection
