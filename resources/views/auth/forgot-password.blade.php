@extends('layouts.auth')
@section('title', 'Lupa Password')
@section('content')
    <div class="auth-header">
        <div class="auth-header-icon"><i class="fas fa-key"></i></div>
        <h3>Lupa Password</h3>
        <p>Masukkan email untuk reset password</p>
    </div>
    @if(session('status'))
        <div class="auth-alert auth-alert-success mb-3">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('password.email') }}" class="auth-form">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-icon-wrap">
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" required autofocus>
                <i class="fas fa-envelope"></i>
            </div>
            @error('email')<div class="invalid-feedback d-block" style="color:#fca5a5;">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-auth">Kirim Link Reset</button>
    </form>
    <div class="auth-footer mt-3"><a href="{{ route('login') }}" class="auth-link">Kembali ke Login</a></div>
@endsection
