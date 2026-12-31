@php
    $pengguna = auth()->user();

    $menu = [
        'Ringkasan' => [
            [
                'label' => 'Dashboard',
                'ikon' => 'home',
                'href' => route('dashboard'),
                'aktif' => request()->routeIs('dashboard'),
            ],
        ],

        'Direktori' => [
            [
                'label' => 'Data Alumni',
                'ikon' => 'users',
                'href' => route('alumni.index'),
                'aktif' => request()->routeIs('alumni.*'),
            ],
            [
                'label' => 'Program Studi',
                'ikon' => 'file',
                'href' => route('prodi.index'),
                'aktif' => request()->routeIs('prodi.*'),
            ],
        ],

        'Operasional' => [
            [
                'label' => 'Verifikasi Data',
                'ikon' => 'check',
                'href' => route('verifikasi.index'),
                'aktif' => request()->routeIs('verifikasi.*'),
            ],
            [
                'label' => 'Riwayat Aktivitas',
                'ikon' => 'clock',
                'href' => route('activity-logs.index'),
                'aktif' => request()->routeIs('activity-logs.*'),
            ],
            [
                'label' => 'Sampah',
                'ikon' => 'trash',
                'href' => route('sampah'),
                'aktif' => request()->routeIs('sampah') || request()->routeIs('sampah.*'),
            ],
        ],

        'Administrasi' => $pengguna->isSuperAdmin() ? [
            [
                'label' => 'Kelola Admin',
                'ikon' => 'shield',
                'href' => route('akun.index'),
                'aktif' => request()->routeIs('akun.*'),
                'badge' => \App\Models\User::where(
                    'status',
                    \App\Models\User::STATUS_PENDING
                )->count() ?: null,
            ],
        ] : [],

        'Profil' => [
            [
                'label' => 'Profil',
                'ikon' => 'person',
                'href' => route('profil'),
                'aktif' => request()->routeIs('profil'),
            ],
        ],
    ];
@endphp

<aside class="sidebar" id="mainSidebar">
    <div class="sb-logo">
        <img class="lambang" src="{{ asset('images/logo-undip-lambang.png') }}" alt="Lambang Universitas Diponegoro">
        <img class="tulisan" src="{{ asset('images/logo-undip-tulisan.png') }}" alt="Universitas Diponegoro">
    </div>

    {{-- NOTIFIKASI KHUSUS MENU MOBILE --}}
    <div class="mobile-sidebar-notification">
        <button
            type="button"
            id="mobileNotificationToggle"
            aria-expanded="false"
        >
            <span>Notifikasi</span>

            @if ($pengguna->unreadNotifications()->exists())
                <span class="notification-dot"></span>
            @endif
        </button>

        <div id="mobileNotificationDropdown" hidden>
            <div class="notification-dropdown-header">
                <strong>Notifikasi</strong>
            </div>

            <div id="mobileNotificationList">
                <p class="notification-loading">Tekan untuk memuat notifikasi.</p>
            </div>
        </div>
    </div>

    <nav class="sb-nav" aria-label="Menu utama">
        @foreach ($menu as $judul => $daftar)
            @if (count($daftar))
                <p class="sb-judul">{{ $judul }}</p>
                @foreach ($daftar as $item)
                    <a href="{{ $item['href'] }}"
                       class="sb-item {{ ! empty($item['aktif']) ? 'aktif' : '' }}"
                       @if (! empty($item['aktif'])) aria-current="page" @endif>
                        <x-icon :nama="$item['ikon']" />
                        <span>{{ $item['label'] }}</span>
                        @if (! empty($item['badge']))
                            <span class="sb-badge">{{ $item['badge'] }}</span>
                        @endif
                    </a>
                @endforeach
            @endif
        @endforeach
    </nav>

    <div class="sb-user">
        <div class="avatar avatar-xs">
            @if ($pengguna->foto)
                <img src="{{ asset('storage/' . $pengguna->foto) }}" alt="Foto {{ $pengguna->name }}">
            @else
                {{ $pengguna->initials() }}
            @endif
        </div>
        <div>
            <strong>{{ $pengguna->name }}</strong>
            <span>{{ $pengguna->roleLabel() }}</span>
        </div>
    </div>

    <p class="sb-foot">Copyright © Fakultas Teknik Universitas Diponegoro {{ now()->year }}</p>
</aside>