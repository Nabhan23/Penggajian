@php
    $userName = Auth::user()->name ?? 'User';
    $roleName = Auth::user()->role->name ?? 'Guest';
    $unreadNotifs = Auth::user()->unreadNotifications()->recent()->take(5)->get();
    $unreadCount = $unreadNotifs->count();
@endphp
<nav class="top-navbar">
    <div class="d-flex align-items-center gap-2" style="min-width:0;">
        <button id="sidebarToggle" class="touch-target"><i class="bi bi-list"></i></button>
        <span class="navbar-brand">{{ Route::currentRouteName() ? ucwords(str_replace(['.', '-'], ' ', Route::currentRouteName())) : 'Dashboard' }}</span>
    </div>
    <div class="navbar-actions">
        <!-- Notification Bell -->
        <div class="dropdown">
            <a href="#" class="notif-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" id="notifBell" aria-label="Notifikasi">
                <i class="bi bi-bell"></i>
                @if($unreadCount > 0)
                    <span class="badge rounded-pill bg-danger notif-badge" id="notifBadge">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                @else
                    <span class="badge rounded-pill bg-danger notif-badge" id="notifBadge" style="display:none;">0</span>
                @endif
            </a>
            <ul class="dropdown-menu dropdown-menu-end notif-dropdown">
                <li class="notif-header">
                    <strong><i class="bi bi-bell me-1"></i>Notifikasi</strong>
                    @if($unreadCount > 0)
                        <form method="POST" action="{{ route('notifications.read-all') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm text-primary p-0" style="font-size:0.75rem;background:none;border:none;">
                                <i class="bi bi-check2-all me-1"></i>Tandai dibaca
                            </button>
                        </form>
                    @endif
                </li>
                <li class="notif-list">
                    @forelse($unreadNotifs as $n)
                        @php $notifConfig = $n->config; @endphp
                        <div class="notif-item">
                            <a href="{{ route('notifications.show', $n) }}" class="d-flex gap-2">
                                <div class="flex-shrink-0 mt-1">
                                    <div style="width:32px;height:32px;border-radius:50%;background:{{ $notifConfig['bg'] }};display:flex;align-items:center;justify-content:center;">
                                        <i class="bi {{ $notifConfig['icon'] }}" style="font-size:0.9rem;color:{{ $notifConfig['color'] }};"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1" style="min-width:0;">
                                    <div style="font-size:0.82rem;color:#111827;font-weight:600;">{{ $notifConfig['title'] }}</div>
                                    <div class="text-truncate" style="font-size:0.78rem;color:#6b7280;">{{ $notifConfig['text'] }}</div>
                                    <div style="font-size:0.72rem;color:#9ca3af;">{{ $n->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="flex-shrink-0 align-self-center">
                                    <i class="bi bi-chevron-right" style="font-size:0.7rem;color:#d1d5db;"></i>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="text-center py-4 px-3">
                            <i class="bi bi-bell-slash" style="font-size:1.5rem;color:#d1d5db;"></i>
                            <div style="font-size:0.82rem;color:#9ca3af;margin-top:4px;">Tidak ada notifikasi baru</div>
                        </div>
                    @endforelse
                </li>
                <li class="notif-footer">
                    <a href="{{ route('notifications.index') }}"><i class="bi bi-clock-history me-1"></i>Lihat Semua Notifikasi</a>
                </li>
            </ul>
        </div>

        <!-- Role Badge -->
        <span class="badge bg-primary role-badge" style="font-size:0.72rem;padding:0.35em 0.7em;border-radius:8px;">{{ $roleName }}</span>

        <!-- User Dropdown -->
        <div class="dropdown user-dropdown">
            <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown" aria-label="Menu pengguna">
                <div class="user-avatar">{{ strtoupper(substr($userName, 0, 1)) }}</div>
                <span class="user-name">{{ $userName }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom p-1" style="min-width:200px;">
                <li><a class="dropdown-item rounded-2 py-2" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item rounded-2 py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
