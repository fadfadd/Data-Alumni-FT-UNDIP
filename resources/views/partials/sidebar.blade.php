@php
    $pengguna = auth()->user();

    // Link otomatis aktif kalau route-nya sudah dibuat teman. Kalau belum, tetap '#'.
    $rute = fn (string $nama) => Route::has($nama) ? route($nama) : '#';

    $alumniHref = match (true) {
        Route::has('alumni.index') => route('alumni.index'),
        Route::has('data-alumni.index') => route('data-alumni.index'),
        default => '#',
    };
    $alumniAktif = request()->routeIs('alumni.*') || request()->routeIs('alumni.*') || request()->routeIs('data-alumni.*');

    // Untuk melihat lencana angka seperti desain, ganti 'badge' => null menjadi 'badge' => 5.
    $menu = [
        'Ringkasan' => [
            ['label' => 'Dashboard', 'ikon' => 'home', 'href' => route('dashboard'), 'aktif' => request()->routeIs('dashboard')],
        ],
        'Data Alumni' => [
            ['label' => 'Data Alumni', 'ikon' => 'users', 'href' => $alumniHref, 'aktif' => $alumniAktif],
            ['label' => 'Program Studi', 'ikon' => 'file', 'href' => $rute('prodi.index'), 'aktif' => request()->routeIs('prodi.*')],
        ],
        'Operasional' => [
            [
                'label' => 'Verifikasi Data',
                'ikon' => 'check',
                'href' => $rute('verifikasi.index'),
                'aktif' => request()->routeIs('verifikasi.*'),
                'badge' => null
            ],
            [
                'label' => 'Laporan dan Grafik',
                'ikon' => 'clipboard',
                'href' => '#'
            ],
            [
                'label' => 'Riwayat Aktivitas',
                'ikon' => 'clock',
                'href' => route('activity-logs.index'),
                'aktif' => request()->routeIs('activity-logs.*')
            ],
            [
                'label' => 'Pengaturan',
                'ikon' => 'settings',
                'href' => '#'
            ],
            [
                'label' => 'Sampah',
                'ikon' => 'trash',
                'href' => '#'
            ],
        ],
        'Administrasi' => array_filter([
            $pengguna->isSuperAdmin()
                ? [
                    'label' => 'Kelola Admin',
                    'ikon' => 'shield',
                    'href' => $rute('akun.index'),
                    'aktif' => request()->routeIs('akun.*'),
                    'badge' => \App\Models\User::where('status', \App\Models\User::STATUS_PENDING)->count() ?: null,
                ]
                : null,
            ['label' => 'Profil', 'ikon' => 'person', 'href' => route('profil'), 'aktif' => request()->routeIs('profil')],
        ]),
    ];
@endphp

<aside class="sidebar">
    <div class="sb-logo">
        <img class="lambang" src="{{ asset('images/logo-undip-lambang.png') }}" alt="Lambang Universitas Diponegoro">
        <img class="tulisan" src="{{ asset('images/logo-undip-tulisan.png') }}" alt="Universitas Diponegoro">
    </div>

    <nav class="sb-nav" aria-label="Menu utama">
        @foreach ($menu as $judul => $daftar)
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