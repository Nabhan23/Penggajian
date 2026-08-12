@extends('layouts.auth')
@section('title', 'Konfirmasi Password')
@section('content')
    <div class="auth-header">
        <div class="auth-header-icon"><i class="fas fa-shield-halved"></i></div>
        <h3>Konfirmasi Password</h3>
        <p>Masukkan password untuk melanjutkan</p>
    </div>
    <form method="POST" action="{{ route('password.confirm') }}" class="auth-form">
        @csrf
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-icon-wrap">
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required autofocus>
                <i class="fas fa-lock"></i>
            </div>
            @error('password')<div class="invalid-feedback d-block" style="color:#fca5a5;">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-auth">Konfirmasi</button>
    </form>
@endsection
