@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    @php $roleParam = request()->query('role'); @endphp

    <div class="auth-header">
        <div class="auth-header-icon"><i class="fas fa-sign-in-alt"></i></div>
        <h3>Masuk ke Akun</h3>
        <p>Masukkan email dan password Anda</p>
    </div>

    @if(session('status'))
        <div class="auth-alert auth-alert-success mb-3">
            <i class="fas fa-check-circle me-1"></i> {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="auth-alert auth-alert-danger mb-3">
            <i class="fas fa-exclamation-triangle me-1"></i>
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-1" style="padding-left:1.2rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="auth-form">
        @csrf
        <div class="mb-2">
            <label for="email" class="form-label">Email</label>
            <div class="input-icon-wrap">
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" required autofocus>
                <i class="fas fa-envelope"></i>
            </div>
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-icon-wrap">
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       id="password" name="password" placeholder="Masukkan password" required>
                <i class="fas fa-lock"></i>
                <button type="button" class="input-icon-toggle" onclick="togglePass('password', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            <div class="mt-2 text-end">
                <a href="{{ route('password.request') }}" class="text-decoration-none" style="font-size:0.85rem;color:#4f46e5;">
                    <i class="fas fa-key me-1"></i> Lupa Password?
                </a>
            </div>
        </div>

        <button type="submit" class="btn btn-auth mb-2">
            <i class="fas fa-sign-in-alt me-1"></i> Masuk
        </button>
    </form>

    <div class="auth-divider"><span>atau</span></div>
    <div class="auth-footer">
        Belum punya akun?
        <a href="{{ route('register') }}{{ $roleParam ? '?role=' . $roleParam : '' }}">Daftar</a>
    </div>
@endsection

@section('scripts')
<script>
    function togglePass(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>
@endsection
