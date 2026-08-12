@php
    $role = Auth::user()->role?->slug ?? 'guest';
    $currentRoute = Route::currentRouteName();
@endphp
<nav class="sidebar-nav">
    <a href="{{ route('dashboard') }}" class="nav-item {{ str_contains($currentRoute, 'dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
    </a>

    @if($role === 'admin' || $role === 'hrd')
        <div class="nav-label">Master Data</div>
        <a href="{{ route($routePrefix . 'departments.index') }}" class="nav-item {{ str_contains($currentRoute, 'departments') ? 'active' : '' }}">
            <i class="bi bi-building"></i> <span>Departemen</span>
        </a>
        <a href="{{ route($routePrefix . 'positions.index') }}" class="nav-item {{ str_contains($currentRoute, 'positions') ? 'active' : '' }}">
            <i class="bi bi-briefcase"></i> <span>Jabatan</span>
        </a>
        <a href="{{ route($routePrefix . 'employees.index') }}" class="nav-item {{ str_contains($currentRoute, 'employees') ? 'active' : '' }}">
            <i class="bi bi-people"></i> <span>Karyawan</span>
        </a>
        <div class="nav-label">Operasional</div>
        <a href="{{ route($routePrefix . 'attendances.index') }}" class="nav-item {{ str_contains($currentRoute, 'attendances') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> <span>Absensi</span>
        </a>
        <a href="{{ route($routePrefix . 'leaves.index') }}" class="nav-item {{ str_contains($currentRoute, 'leaves') ? 'active' : '' }}">
            <i class="bi bi-calendar-event"></i> <span>Cuti</span>
        </a>
        <div class="nav-label">Keuangan</div>
        @if($role === 'admin')
            <a href="{{ route($routePrefix . 'allowances.index') }}" class="nav-item {{ str_contains($currentRoute, 'allowances') ? 'active' : '' }}">
                <i class="bi bi-gift"></i> <span>Tunjangan</span>
            </a>
            <a href="{{ route($routePrefix . 'deductions.index') }}" class="nav-item {{ str_contains($currentRoute, 'deductions') ? 'active' : '' }}">
                <i class="bi bi-dash-circle"></i> <span>Potongan</span>
            </a>
        @endif
        <a href="{{ route($routePrefix . 'payrolls.index') }}" class="nav-item {{ str_contains($currentRoute, 'payrolls') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> <span>Penggajian</span>
        </a>
        <a href="{{ route($routePrefix . 'salary-slips.index') }}" class="nav-item {{ str_contains($currentRoute, 'salary-slips') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> <span>Slip Gaji</span>
        </a>
        <div class="nav-label">Laporan</div>
        <a href="{{ route($routePrefix . 'reports.index') }}" class="nav-item {{ str_contains($currentRoute, 'reports') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i> <span>Laporan</span>
        </a>
    @endif

    @if($role === 'employee')
        <div class="nav-label">Menu Saya</div>
        <a href="{{ route('employee.attendances.index') }}" class="nav-item {{ str_contains($currentRoute, 'attendances') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> <span>Absensi Saya</span>
        </a>
        <a href="{{ route('employee.leaves.index') }}" class="nav-item {{ str_contains($currentRoute, 'leaves') ? 'active' : '' }}">
            <i class="bi bi-calendar-event"></i> <span>Cuti Saya</span>
        </a>
        <a href="{{ route('employee.salary-slips.index') }}" class="nav-item {{ str_contains($currentRoute, 'salary-slips') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> <span>Slip Gaji</span>
        </a>
    @endif

    <div class="nav-label">Akun</div>
    <a href="{{ route('profile.edit') }}" class="nav-item {{ str_contains($currentRoute, 'profile') ? 'active' : '' }}">
        <i class="bi bi-person"></i> <span>Profil</span>
    </a>
</nav>
