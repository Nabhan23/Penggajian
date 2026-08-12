@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
    @php $roleParam = request()->query('role'); @endphp

    <div class="auth-header">
        <div class="auth-header-icon"><i class="fas fa-user-plus"></i></div>
        <h3>Buat Akun Baru</h3>
        <p>Daftar untuk mengakses sistem penggajian</p>
    </div>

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

    <form method="POST" action="{{ route('register') }}" class="auth-form">
        @csrf
        <div class="mb-2">
            <label for="name" class="form-label">Nama Lengkap</label>
            <div class="input-icon-wrap">
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                       id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama" required autofocus>
                <i class="fas fa-user"></i>
            </div>
            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="mb-2">
            <label for="email" class="form-label">Email</label>
            <div class="input-icon-wrap">
                <input type="email" class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" required>
                <i class="fas fa-envelope"></i>
            </div>
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="mb-2">
            <label for="role_id" class="form-label">Daftar Sebagai</label>
            <div class="input-icon-wrap">
                <select class="form-select @error('role_id') is-invalid @enderror"
                        id="role_id" name="role_id" required>
                    <option value="" disabled {{ !$selectedRoleId ? 'selected' : '' }}>-- Pilih Peran --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ $selectedRoleId == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                <i class="fas fa-id-badge"></i>
            </div>
            <div class="form-text"><i class="fas fa-info-circle me-1"></i> Admin hanya dapat dibuat oleh administrator</div>
            @error('role_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="mb-2">
            <label for="password" class="form-label">Password</label>
            <div class="input-icon-wrap">
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       id="password" name="password" placeholder="Masukkan password" required>
                <i class="fas fa-lock"></i>
                <button type="button" class="input-icon-toggle" onclick="togglePass('password', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <div class="form-text" style="color: rgba(255,255,255,0.35);">
                <i class="fas fa-info-circle me-1"></i> Minimal 8 karakter, harus ada huruf besar, huruf kecil, angka, dan simbol (contoh: <strong>Pass@123</strong>)
            </div>
            @error('password')<div class="invalid-feedback d-block" style="color:#fca5a5;">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <div class="input-icon-wrap">
                <input type="password" class="form-control"
                       id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                <i class="fas fa-shield-halved"></i>
            </div>
        </div>

        <button type="submit" class="btn btn-auth mb-2">
            <i class="fas fa-rocket me-1"></i> Daftar Sekarang
        </button>
    </form>

    <div class="auth-divider"><span>atau</span></div>
    <div class="auth-footer">
        Sudah punya akun?
        <a href="{{ route('login') }}{{ $roleParam ? '?role=' . $roleParam : '' }}">Masuk</a>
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

    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Terdaftar!',
                    text: '{{ session("success") }}',
                    confirmButtonColor: '#4f46e5',
                    confirmButtonText: 'OK, Mengerti',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    customClass: { popup: 'swal-dark' }
                }).then(function() {
                    window.location.href = '{{ route("login") }}';
                });
            } else {
                window.location.href = '{{ route("login") }}';
            }
        @endif

        @if($errors->any())
            if (typeof Swal !== 'undefined') {
                var errorMessages = {!! json_encode($errors->all()) !!};
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Mendaftar',
                    html: errorMessages.join('<br>'),
                    confirmButtonColor: '#4f46e5',
                    confirmButtonText: 'Coba Lagi',
                    customClass: { popup: 'swal-dark' }
                });
            }
        @endif
    });
</script>
@endsection
