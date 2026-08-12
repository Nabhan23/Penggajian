@extends('layouts.app')
@section('title', 'Ubah Password')
@section('content')
    <div class="mb-3"><h4 class="fw-bold">Ubah Password</h4></div>
    <div class="card border-0 shadow-sm" style="max-width:500px;"><div class="card-body">
        <form method="POST" action="{{ route('profile.password.update') }}">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label">Password Lama</label><input type="password" name="current_password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Konfirmasi</label><input type="password" name="password_confirmation" class="form-control" required></div>
            <button type="submit" class="btn btn-primary">Ubah Password</button>
        </form>
    </div></div>
@endsection
