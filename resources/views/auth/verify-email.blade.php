@extends('layouts.auth')
@section('title', 'Verifikasi Email')
@section('content')
    <div class="auth-header">
        <div class="auth-header-icon"><i class="fas fa-envelope-check"></i></div>
        <h3>Verifikasi Email</h3>
        <p>Silakan verifikasi email Anda</p>
    </div>
    <div class="auth-alert mb-3">Kami telah mengirim link verifikasi ke email Anda.</div>
    <form method="POST" action="{{ route('verification.send') }}" class="auth-form">
        @csrf
        <button type="submit" class="btn btn-auth mb-2">Kirim Ulang Email Verifikasi</button>
    </form>
    <div class="auth-footer mt-2">
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">@csrf
            <button type="submit" class="btn btn-link auth-link" style="text-decoration:none;">Logout</button>
        </form>
    </div>
@endsection
