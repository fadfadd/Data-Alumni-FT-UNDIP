<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Alumni Fakultas Teknik UNDIP</title>
    <!-- Google Font Alexandria -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <!-- Library Export Nyata: jsPDF + AutoTable, xlsx-js-style, dan docx -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>
    <script src="https://unpkg.com/docx@7.8.2/build/index.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Alexandria', 'sans-serif'],
                    },
                    colors: {
                        undip: {
                            navy: '#0B2852',
                            blue: '#17477F',
                            light: '#DCE8F8',
                            gold: '#FFE18E',
                            goldText: '#F5CA5C',
                            breadcrumb: '#DFB848',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        *, *::before, *::after {
            font-family: 'Alexandria', sans-serif;
            box-sizing: border-box;
        }
        body {
            background-color: #FFFFFF;
            color: #0B2852;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }
        .sidebar {
            width: 245px;
            background: linear-gradient(180deg, #082250 0%, #0f3470 55%, #1a4687 100%);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 40;
            display: flex;
            flex-direction: column;
            padding: 1.4rem 0.9rem 0.9rem;
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            color: #FFFFFF;
            user-select: none;
        }
        .sidebar::-webkit-scrollbar {
            display: none;
        }
        .sb-logo {
            text-align: center;
            margin-bottom: 1.1rem;
        }
        .sb-logo .lambang {
            display: block;
            height: 76px;
            width: auto;
            margin: 0 auto 0.55rem;
            object-fit: contain;
        }
        .sb-logo .tulisan {
            display: block;
            width: 128px;
            height: auto;
            margin: 0 auto;
            object-fit: contain;
        }
        .sb-nav {
            flex: 1;
        }
        .sb-judul {
            margin: 1.05rem 0 0.35rem 0.6rem;
            font-size: 0.62rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.85);
        }
        .sb-judul:first-child {
            margin-top: 0.25rem;
        }
        .sb-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.5rem 0.6rem;
            margin-bottom: 0.1rem;
            border-radius: 10px;
            font-size: 0.78rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.62);
            text-decoration: none;
            transition: background 0.16s ease, color 0.16s ease;
        }
        .sb-item svg {
            width: 1rem !important;
            height: 1rem !important;
            flex: 0 0 1rem;
            fill: currentColor;
        }
        .sb-item:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }
        .sb-item.aktif {
            background: #0a2150;
            color: #f5c93c;
        }
        .sb-badge {
            margin-left: auto;
            min-width: 1.15rem;
            height: 1.15rem;
            padding: 0 0.3rem;
            display: grid;
            place-items: center;
            border-radius: 999px;
            background: #FFFFFF;
            color: #0b2454;
            font-size: 0.62rem;
            font-weight: 700;
        }
        .sb-user {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-top: 1rem;
            padding: 0.55rem 0.65rem;
            border-radius: 12px;
            background: #FFFFFF;
            color: #0b2454;
            text-decoration: none;
        }
        .sb-user .avatar {
            width: 2rem;
            height: 2rem;
            flex: 0 0 auto;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #0b2454;
            color: #FFFFFF;
            font-size: 0.65rem;
            font-weight: 600;
        }
        .sb-user strong {
            display: block;
            overflow: hidden;
            font-size: 0.72rem;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .sb-user span {
            display: block;
            font-size: 0.62rem;
            color: #6b7280;
        }
        .sb-foot {
            margin: 0.6rem 0 0;
            text-align: center;
            font-size: 0.55rem;
            letter-spacing: 0.12em;
            color: rgba(255, 255, 255, 0.4);
        }
        .main-content {
            margin-left: 245px;
            min-height: 100vh;
            background: #FFFFFF;
            position: relative;
        }
        .ambient-glow {
            position: absolute;
            top: 0;
            right: 0;
            width: 500px;
            height: 200px;
            background: radial-gradient(ellipse at 95% 0%, rgba(23, 71, 127, 0.35) 0%, rgba(246, 206, 98, 0.45) 45%, rgba(255, 255, 255, 0) 78%);
            pointer-events: none;
            z-index: 1;
        }
        .dashboard-main-title {
            position: relative;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: transparent;
            line-height: 1.15;
            display: inline-block;
            user-select: none;
        }
        .dashboard-main-title::before {
            content: attr(data-text);
            position: absolute;
            left: 0;
            top: 0;
            z-index: 1;
            -webkit-text-stroke: 6px #FFFFFF;
            -webkit-text-fill-color: #FFFFFF;
            filter: drop-shadow(0px 2px 5px rgba(11, 40, 82, 0.16));
        }
        .dashboard-main-title::after {
            content: attr(data-text);
            position: absolute;
            left: 0;
            top: 0;
            z-index: 2;
            background: linear-gradient(180deg, #1B5294 0%, #082145 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .kpi-number-grad {
            font-size: 28px;
            font-weight: 700;
            line-height: 1;
            background: linear-gradient(180deg, #FFE48A 0%, #E7BA43 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }
        .donut-center-grad {
            font-size: 24px;
            font-weight: 800;
            line-height: 1;
            background: linear-gradient(180deg, #16447A 0%, #082145 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }
        .btn-laporan {
            background: #FFFFFF;
            border: 1px solid #EDF2F7;
            box-shadow: 0 4px 14px rgba(11, 40, 82, 0.08);
            transition: all 0.2s ease;
        }
        .btn-laporan:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(11, 40, 82, 0.12);
        }
        .bell-notif-popover {
            background: #FFFFFF;
            border: 1px solid #F1F5F9;
            box-shadow: 0 12px 32px rgba(11, 40, 82, 0.14);
            border-radius: 18px;
            transition: opacity 0.18s ease, transform 0.18s ease;
        }
        .kpi-card-grad {
            background: linear-gradient(180deg, #09254D 0%, #154278 100%);
            border: 1px solid #1E4E87;
            box-shadow: 0 8px 18px rgba(11, 40, 82, 0.16);
            border-radius: 14px;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.35s ease;
            will-change: transform;
        }
        .kpi-card-grad.is-near {
            box-shadow: 0 12px 24px rgba(11, 40, 82, 0.28);
            border-color: rgba(255, 225, 142, 0.45);
        }
        .white-panel {
            background: #FFFFFF;
            border: 1px solid #F1F5F9;
            box-shadow: 0 8px 26px rgba(11, 40, 82, 0.09);
            border-radius: 18px;
        }
        .table-panel-grad {
            background: linear-gradient(180deg, #071F41 0%, #174983 100%);
            box-shadow: 0 10px 26px rgba(11, 40, 82, 0.22);
            border-radius: 16px;
        }
        .table-title-grad {
            background: linear-gradient(180deg, #FFFFFF 20%, #B8D4F5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }
        .table-gold-grad {
            background: linear-gradient(180deg, #FFE48A 0%, #DFB33D 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }
        .notif-item-card {
            background: linear-gradient(180deg, #082246 0%, #15447B 100%);
            border: 1px solid #1E4E87;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(11, 40, 82, 0.14);
            height: 64px;
            min-height: 64px;
            display: flex;
            align-items: center;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.35s ease;
            will-change: transform;
            cursor: pointer;
        }
        .notif-item-card.is-near {
            box-shadow: 0 10px 20px rgba(11, 40, 82, 0.24);
            border-color: rgba(255, 225, 142, 0.45);
        }
        .notif-dot-grad {
            background: linear-gradient(180deg, #FFE48A 0%, #DFB33D 100%);
        }
        .notif-title-grad {
            background: linear-gradient(180deg, #FFE48A 0%, #E7BA43 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: block;
        }
        .notif-list-fixed {
            height: 218px;
            max-height: 218px;
            display: flex;
            flex-direction: column;
            gap: 13px;
            scrollbar-gutter: stable;
        }
        .notif-list-fixed.is-scrollable {
            overflow-y: auto;
            padding-right: 4px;
            scroll-behavior: smooth;
        }
        .notif-list-fixed.is-scrollable::-webkit-scrollbar {
            width: 4px;
        }
        .notif-list-fixed.is-scrollable::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background: #989898;
            border-radius: 9999px;
        }
        .export-format-card {
            background: #FFFFFF;
            border: 1.5px solid #F1F5F9;
            box-shadow: 0 6px 20px rgba(11, 40, 82, 0.08);
            border-radius: 16px;
            transition: all 0.22s ease;
        }
        .export-format-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(11, 40, 82, 0.12);
        }
        .export-format-card.active {
            border: 1.8px solid #E5B93B;
            box-shadow: 0 8px 22px rgba(229, 185, 59, 0.22);
        }
        .periode-pill-btn {
            background: linear-gradient(180deg, #FFE58F 0%, #F4CA56 100%);
            box-shadow: 0 4px 12px rgba(223, 184, 72, 0.35);
            transition: all 0.2s ease;
        }
        .periode-pill-btn:hover {
            filter: brightness(1.02);
        }
        .periode-option-card {
            background: #FFFFFF;
            border: 1.5px solid #EDF2F7;
            box-shadow: 0 4px 14px rgba(11, 40, 82, 0.06);
            border-radius: 14px;
            transition: all 0.2s ease;
        }
        .periode-option-card.active {
            border: 1.8px solid #E5B93B;
            box-shadow: 0 6px 18px rgba(229, 185, 59, 0.18);
        }
        .year-select-box {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 12px rgba(11, 40, 82, 0.06);
            border-radius: 12px;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
        }
    </style>
</head>
<body class="antialiased">
    @php
        $totalAlumniCount = $totalAlumni ?? \Illuminate\Support\Facades\DB::table('alumnis')->count();
        $lulusan2007Count = $lulusan2007 ?? \Illuminate\Support\Facades\DB::table('alumnis')->where('tahun_lulus', 2007)->count();

        $prodiRows = ($perProdi ?? \Illuminate\Support\Facades\DB::table('alumnis')
            ->select('program_studi', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('program_studi')
            ->orderByDesc('total')
            ->get())->map(function ($item) {
                $name = (string) $item->program_studi;
                $lower = strtolower($name);
                $kode = match (true) {
                    str_contains($lower, 'sipil') => 'SIPIL',
                    str_contains($lower, 'arsitektur') => 'ARSITEK',
                    str_contains($lower, 'kimia') => 'KIMIA',
                    str_contains($lower, 'planologi'), str_contains($lower, 'wilayah') => 'PLANOLOGI',
                    str_contains($lower, 'industri') => 'INDUSTRI',
                    str_contains($lower, 'mesin') => 'MESIN',
                    str_contains($lower, 'elektro') => 'ELEKTRO',
                    str_contains($lower, 'lingkungan') => 'LINGKUNGAN',
                    default => strtoupper(mb_substr(preg_replace('/[^A-Za-z]/', '', $name), 0, 8)),
                };

                return [
                    'prodi' => $name,
                    'kode' => $kode,
                    'jumlah' => (int) $item->total,
                ];
            })->values();

        $prodiCount = $prodiRows->count();

        $belumLengkapCount = \Illuminate\Support\Facades\DB::table('alumnis')
            ->where(function ($q) {
                $q->whereNull('tahun_lulus')
                    ->orWhereNull('program_studi')
                    ->orWhere('program_studi', '')
                    ->orWhereNull('pulau')
                    ->orWhere('pulau', '')
                    ->orWhereIn('pulau', ['Tidak Diketahui', 'Lainnya']);
            })->count();

        $menungguVerifikasiCount = \Illuminate\Support\Facades\DB::table('alumnis')
            ->where('is_verified', 0)
            ->count();

        $pulauOrder = ['Jawa', 'Sumatera', 'Kalimantan', 'Sulawesi', 'Papua', 'Tidak Diketahui'];
        $rawPulau = \Illuminate\Support\Facades\DB::table('alumnis')
            ->select(
                \Illuminate\Support\Facades\DB::raw("CASE WHEN pulau IS NULL OR pulau = '' OR pulau = 'Lainnya' THEN 'Tidak Diketahui' ELSE pulau END as kategori_pulau"),
                \Illuminate\Support\Facades\DB::raw('count(*) as total')
            )
            ->groupBy('kategori_pulau')
            ->pluck('total', 'kategori_pulau');

        $pulauRows = collect($pulauOrder)->map(function ($p) use ($rawPulau, $totalAlumniCount) {
            $jumlah = (int) ($rawPulau[$p] ?? 0);
            $persen = $totalAlumniCount > 0 ? round(($jumlah / $totalAlumniCount) * 100) . '%' : '0%';
            return [
                'pulau' => $p,
                'jumlah' => $jumlah,
                'persentase' => $persen,
            ];
        })->values();

        $tahunRows = ($perTahun ?? \Illuminate\Support\Facades\DB::table('alumnis')
            ->whereNotNull('tahun_lulus')
            ->select('tahun_lulus', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('tahun_lulus')
            ->orderBy('tahun_lulus')
            ->get())->map(function ($t) {
                return [
                    'tahun' => (int) $t->tahun_lulus,
                    'jumlah' => (int) $t->total,
                ];
            })->values();

        $formatAlumniRow = function ($row) {
            $parts = preg_split('/\s+/', trim((string) $row->nama));
            $inisial = strtoupper(
                mb_substr($parts[0] ?? 'A', 0, 1) .
                (count($parts) > 1 ? mb_substr(end($parts), 0, 1) : mb_substr($parts[0] ?? 'L', 1, 1))
            );
            $tgl = $row->created_at
                ? \Carbon\Carbon::parse($row->created_at)->locale('id')->translatedFormat('d M Y')
                : '-';

            return [
                'inisial' => $inisial,
                'nama' => (string) $row->nama,
                'nim' => (string) $row->nim,
                'prodi' => (string) $row->program_studi,
                'tahunLulus' => $row->tahun_lulus ? (int) $row->tahun_lulus : '-',
                'diinputOleh' => (string) ($row->diinput_oleh ?? 'Admin Fakultas'),
                'tanggalInput' => $tgl,
                'metode' => ($row->metode_input ?? 'Impor') === 'Manual' ? 'Manual' : 'Impor',
                'pulau' => (string) ($row->pulau ?? 'Tidak Diketahui'),
            ];
        };

        $latestRows = ($alumniTerbaru ?? \Illuminate\Support\Facades\DB::table('alumnis')
            ->latest('id')
            ->limit(10)
            ->get())->map($formatAlumniRow)->values();

        $allAlumniReportRows = \Illuminate\Support\Facades\DB::table('alumnis')
            ->orderByDesc('tahun_lulus')
            ->orderBy('nama')
            ->get()
            ->map($formatAlumniRow)
            ->values();

        $pengguna = auth()->user();

        $alumniHref = match (true) {
            \Illuminate\Support\Facades\Route::has('alumni.index') => route('alumni.index'),
            \Illuminate\Support\Facades\Route::has('alumnis.index') => route('alumnis.index'),
            \Illuminate\Support\Facades\Route::has('data-alumni.index') => route('data-alumni.index'),
            default => '#',
        };
        $alumniActive = request()->routeIs('alumni.*') || request()->routeIs('alumnis.*') || request()->routeIs('data-alumni.*');

        $prodiHref = \Illuminate\Support\Facades\Route::has('prodi.index') ? route('prodi.index') : '#';
        $verifikasiHref = \Illuminate\Support\Facades\Route::has('verifikasi.index') ? route('verifikasi.index') : '#';
        $logsHref = \Illuminate\Support\Facades\Route::has('activity-logs.index') ? route('activity-logs.index') : '#';
        $sampahHref = \Illuminate\Support\Facades\Route::has('sampah.index') ? route('sampah.index') : '#';
        $profilHref = \Illuminate\Support\Facades\Route::has('profil') ? route('profil') : '#';

        $menu = [
            'Ringkasan' => [
                ['label' => 'Dashboard', 'ikon' => 'home', 'href' => route('dashboard'), 'aktif' => request()->routeIs('dashboard')],
            ],
            'Data Alumni' => [
                ['label' => 'Data Alumni', 'ikon' => 'users', 'href' => $alumniHref, 'aktif' => $alumniActive],
                ['label' => 'Program Studi', 'ikon' => 'file', 'href' => $prodiHref, 'aktif' => request()->routeIs('prodi.*')],
            ],
            'Operasional' => [
                ['label' => 'Verifikasi Data', 'ikon' => 'check', 'href' => $verifikasiHref, 'aktif' => request()->routeIs('verifikasi.*'), 'badge' => null],
                ['label' => 'Laporan dan Grafik', 'ikon' => 'clipboard', 'href' => '#open-laporan', 'aktif' => false],
                ['label' => 'Riwayat Aktivitas', 'ikon' => 'clock', 'href' => $logsHref, 'aktif' => request()->routeIs('activity-logs.*')],
                ['label' => 'Sampah', 'ikon' => 'trash', 'href' => $sampahHref, 'aktif' => request()->routeIs('sampah.*')],
            ],
            'Administrasi' => array_filter([
                $pengguna->isSuperAdmin()
                    ? [
                        'label' => 'Kelola Admin',
                        'ikon' => 'shield',
                        'href' => \Illuminate\Support\Facades\Route::has('akun.index') ? route('akun.index') : '#',
                        'aktif' => request()->routeIs('akun.*'),
                        'badge' => \App\Models\User::where('status', \App\Models\User::STATUS_PENDING)->count() ?: null,
                    ]
                    : null,
                ['label' => 'Profil', 'ikon' => 'person', 'href' => $profilHref, 'aktif' => request()->routeIs('profil')],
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
                       @if ($item['href'] === '#open-laporan') data-open-laporan="true" @endif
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

        <a href="{{ $profilHref }}" class="sb-user">
            <div class="avatar">{{ $pengguna->initials() }}</div>
            <div>
                <strong>{{ $pengguna->name }}</strong>
                <span>{{ $pengguna->roleLabel() }}</span>
            </div>
        </a>
        <p class="sb-foot">Copyright © Fakultas Teknik Universitas Diponegoro {{ now()->year }}</p>
    </aside>

    <!-- MAIN CONTENT WORKSPACE -->
    <main class="main-content px-9 py-6">
        <div class="ambient-glow"></div>

        <!-- HEADER SECTION -->
        <div class="relative z-20 flex items-end justify-between gap-4 mb-5">
            <div>
                <div class="text-[11.5px] font-normal text-[#989898] mb-1.5">
                    Fakultas Teknik &nbsp;&gt;&nbsp; <span class="text-[#DFB848] font-semibold">Dashboard</span>
                </div>
                <h1 class="dashboard-main-title" data-text="Dashboard">Dashboard</h1>
                <p class="text-[12.5px] text-[#989898] mt-1 font-normal">Ringkasan data alumni Fakultas Teknik</p>
            </div>

            <div class="flex flex-col items-end justify-between gap-4 relative">
                <div class="flex items-center gap-3.5 relative">
                    <button id="bellNotifBtn" type="button" class="relative p-1 hover:opacity-85 transition cursor-pointer" aria-label="Notifikasi">
                        <svg class="w-[21px] h-[22px]" viewBox="0 0 24 25" fill="none">
                            <defs>
                                <linearGradient id="bellGrad" x1="0" y1="0" x2="0" y2="25" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#092246"/>
                                    <stop offset="100%" stop-color="#17477F"/>
                                </linearGradient>
                                <mask id="bellCutoutMask">
                                    <rect width="24" height="25" fill="white"/>
                                    <circle cx="18.6" cy="5.6" r="5.3" fill="black"/>
                                </mask>
                            </defs>
                            <g mask="url(#bellCutoutMask)" fill="url(#bellGrad)">
                                <path d="M12 2.2C7.3 2.2 4.2 5.4 4.2 10.1V13.8L2.2 17.5C1.7 18.4 2.3 19.5 3.4 19.5H20.6C21.7 19.5 22.3 18.4 21.8 17.5L19.8 13.8V10.1C19.8 5.4 16.7 2.2 12 2.2Z"/>
                                <path d="M8.7 20.8C9.2 22.4 10.5 23.5 12 23.5C13.5 23.5 14.8 22.4 15.3 20.8H8.7Z"/>
                            </g>
                            <circle cx="18.6" cy="5.6" r="3.1" fill="url(#bellGrad)"/>
                        </svg>
                    </button>

                    <div id="bellNotifPopover" class="bell-notif-popover hidden absolute top-[44px] right-[44px] w-[262px] px-5 py-4 z-30 select-none">
                        <div class="text-[13px] font-bold text-[#0B2852] leading-tight">Notifikasi</div>
                        <div class="text-[11.5px] text-[#8E96A4] mt-1 font-normal">{{ number_format($totalAlumniCount, 0, ',', '.') }} data alumni aktif di database</div>
                    </div>

                   <a href="{{ $profilHref }}" title="Profil Akun" aria-label="Profil Akun" class="w-9 h-9 rounded-full overflow-hidden bg-gradient-to-b from-[#09244B] to-[#16457C] text-white font-semibold text-xs shadow-sm flex items-center justify-center hover:opacity-90 transition cursor-pointer">
                        @if ($pengguna->foto)
                            <img src="{{ asset('storage/' . $pengguna->foto) }}" alt="Foto {{ $pengguna->name }}" class="w-full h-full object-cover">
                        @else
                            {{ $pengguna->initials() }}
                        @endif
                    </a>
                </div>

                <div class="flex items-center">
                    <button id="openReportModalBtn" type="button" class="btn-laporan rounded-full px-5 py-2 text-[11.5px] font-semibold text-[#0B2852] flex items-center gap-2 cursor-pointer">
                        <svg class="w-3.5 h-3.5 fill-[#DFB848]" viewBox="0 0 24 24">
                            <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                        </svg>
                        <span>Laporan</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- 5 KPI STATS CARDS -->
        <section class="relative z-10 grid grid-cols-5 gap-5 mb-7">
            <div class="kpi-card-grad px-5 py-4 text-white">
                <div class="text-[9px] font-semibold tracking-wider text-white/85 uppercase">TOTAL ALUMNI</div>
                <div class="kpi-number-grad my-2">{{ number_format($totalAlumniCount, 0, ',', '.') }}</div>
                <div class="text-[10px] font-normal text-[#DCE8F8]/90">Seluruh program studi</div>
            </div>
            <div class="kpi-card-grad px-5 py-4 text-white">
                <div class="text-[9px] font-semibold tracking-wider text-white/85 uppercase">LULUSAN 2007</div>
                <div class="kpi-number-grad my-2">{{ number_format($lulusan2007Count, 0, ',', '.') }}</div>
                <div class="text-[10px] font-normal text-[#DCE8F8]/90">Berdasarkan tahun lulus</div>
            </div>
            <div class="kpi-card-grad px-5 py-4 text-white">
                <div class="text-[9px] font-semibold tracking-wider text-white/85 uppercase">PROGRAM STUDI</div>
                <div class="kpi-number-grad my-2">{{ number_format($prodiCount, 0, ',', '.') }}</div>
                <div class="text-[10px] font-normal text-[#DCE8F8]/90">Aktif di fakultas</div>
            </div>
            <div class="kpi-card-grad px-5 py-4 text-white">
                <div class="text-[9px] font-semibold tracking-wider text-white/85 uppercase">DATA BELUM LENGKAP</div>
                <div class="kpi-number-grad my-2">{{ number_format($belumLengkapCount, 0, ',', '.') }}</div>
                <div class="text-[10px] font-normal text-[#DCE8F8]/90">Perlu pemutakhiran data</div>
            </div>
            <div class="kpi-card-grad px-5 py-4 text-white">
                <div class="text-[9px] font-semibold tracking-wider text-white/85 uppercase">MENUNGGU VERIFIKASI</div>
                <div class="kpi-number-grad my-2">{{ number_format($menungguVerifikasiCount, 0, ',', '.') }}</div>
                <div class="text-[10px] font-normal text-[#DCE8F8]/90">Hasil impor perlu dicek</div>
            </div>
        </section>

        <!-- MIDDLE SECTION 1: BAR CHART & PULAU ASAL ALUMNI -->
        <section class="relative z-10 grid grid-cols-12 gap-6 mb-7">
            <div class="col-span-8 white-panel p-7 flex flex-col justify-between">
                <div>
                    <h2 class="text-[15px] font-bold text-[#0B2852]">Jumlah alumni per program studi</h2>
                    <p class="text-[11.5px] text-[#989898] mt-0.5">Angka bertambah otomatis setiap ada data alumni baru yang masuk</p>
                </div>
                <div class="h-[250px] mt-7 relative">
                    <canvas id="barChart"></canvas>
                </div>
            </div>

            <div class="col-span-4 white-panel p-7 flex flex-col justify-between">
                <div>
                    <h2 class="text-[15px] font-bold text-[#0B2852]">Pulau asal alumni</h2>
                    <p class="text-[11.5px] text-[#989898] mt-0.5">Sebaran domisili alumni di 5 pulau</p>
                </div>

                <div class="h-[150px] my-2 flex items-center justify-center relative">
                    <canvas id="donutChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="donut-center-grad">{{ number_format($totalAlumniCount, 0, ',', '.') }}</span>
                        <span class="text-[10.5px] text-[#989898] font-normal mt-1">Alumni</span>
                    </div>
                </div>

                <div class="space-y-2 text-[11px] pt-1">
                    @php
                        $dotClasses = [
                            'from-[#09244B] to-[#17477F]',
                            'from-[#3B76B8] to-[#5C95D6]',
                            'from-[#7FB2E8] to-[#A5CCF2]',
                            'from-[#FFE699] to-[#FBD56E]',
                            'from-[#F0CA5E] to-[#DFB33D]',
                            'from-[#CBD5E1] to-[#E2E8F0]',
                        ];
                    @endphp
                    @foreach($pulauRows as $idx => $pItem)
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-3.5 h-3.5 rounded-full bg-gradient-to-b {{ $dotClasses[$idx] ?? 'from-[#CBD5E1] to-[#E2E8F0]' }} shrink-0"></span>
                                <span class="text-[#989898] font-normal truncate">{{ $pItem['pulau'] }}</span>
                            </div>
                            <div class="flex items-center gap-4 shrink-0">
                                <span class="font-bold text-[#0B2852]">{{ number_format($pItem['jumlah'], 0, ',', '.') }}</span>
                                <span class="text-[#989898] w-8 text-right">{{ $pItem['persentase'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- MIDDLE SECTION 2: LINE CHART & NOTIFICATIONS -->
        <section class="relative z-10 grid grid-cols-1 lg:grid-cols-[1.95fr_1fr] gap-6 mb-7 items-stretch">
            <div class="white-panel p-7 flex flex-col justify-between">
                <div>
                    <h2 class="text-[15.5px] font-bold text-[#0B2852]">Jumlah lulusan per tahun</h2>
                    <p class="text-[11.5px] text-[#989898] mt-1">Data jumlah lulusan berdasarkan tahun kelulusan</p>
                </div>
                <div class="h-[218px] mt-5 relative">
                    <canvas id="lineChart"></canvas>
                </div>
            </div>

            <div class="white-panel p-7 flex flex-col justify-between">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-[15.5px] font-bold text-[#0B2852]">Notifikasi terbaru</h2>
                        <p class="text-[11.5px] text-[#989898] mt-1">Sinkronisasi data impor aktif</p>
                    </div>
                    <button id="toggleNotifBtn" type="button" class="text-[11.5px] font-bold text-[#0B2852] hover:underline cursor-pointer">Semua</button>
                </div>
                <div id="notifListContainer" class="notif-list-fixed mt-5"></div>
            </div>
        </section>

        <!-- BOTTOM TABLE PANEL -->
        <section class="relative z-10 table-panel-grad pt-6 pb-5 text-white mb-6 overflow-hidden">
            <div class="px-7 mb-4">
                <h2 class="text-[15.5px] font-bold table-title-grad leading-tight">10 data alumni terbaru</h2>
                <div class="mt-0.5">
                    <p class="text-[11px] font-medium table-gold-grad">Menampilkan penginput dan waktu data dimasukkan</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full table-fixed text-left border-collapse min-w-[820px]">
                    <colgroup>
                        <col class="w-[68px]">
                        <col class="w-[18%]">
                        <col class="w-[17%]">
                        <col class="w-[24%]">
                        <col class="w-[12%]">
                        <col class="w-[16%]">
                        <col class="w-[13%]">
                    </colgroup>
                    <thead>
                        <tr class="bg-white/[0.08] border-y border-[#93C5FD]/25 text-[11px] font-semibold text-white">
                            <th class="py-3 pl-7 pr-2" aria-label="Avatar"></th>
                            <th class="py-3 px-3">Alumni</th>
                            <th class="py-3 px-3">NIM</th>
                            <th class="py-3 px-3">Program Studi</th>
                            <th class="py-3 px-3">Tahun Lulus</th>
                            <th class="py-3 px-3">Diinput Oleh</th>
                            <th class="py-3 pl-3 pr-7">Metode</th>
                        </tr>
                    </thead>
                    <tbody id="alumniTableBody" class="divide-y divide-[#93C5FD]/25 text-[11px]"></tbody>
                </table>
            </div>

            <div class="px-7 pt-3.5 border-t border-[#93C5FD]/25">
                <a href="{{ $alumniHref }}" class="inline-flex items-center gap-1.5 text-[11px] font-medium table-gold-grad hover:underline transition">
                    <span>Lihat semua data alumni</span>
                </a>
            </div>
        </section>
    </main>

    <!-- MODAL UNDUH LAPORAN -->
    <div id="reportModalBackdrop" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/35 backdrop-blur-[1px] p-4">
        <div class="relative w-full max-w-[760px] bg-white rounded-[22px] shadow-[0_20px_50px_rgba(11,40,82,0.28)] px-8 pt-7 pb-7 transition-all">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-[17px] font-bold text-[#0B2852] leading-tight">Unduh Laporan</h2>
                    <p class="text-[11.5px] text-[#989898] mt-1">Unduh data laporan sesuai format dan periode yang dipilih</p>
                </div>

                <button id="togglePeriodePanelBtn" type="button" class="periode-pill-btn rounded-full px-4 py-2 text-[11px] text-white flex items-center gap-1.5 cursor-pointer shrink-0">
                    <span class="font-bold">Periode</span>
                    <span class="opacity-70">|</span>
                    <span id="periodeButtonLabel" class="font-normal">Semua Periode</span>
                    <svg id="periodeChevron" class="w-3.5 h-3.5 ml-0.5 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
            </div>

            <div class="relative">
                <div class="grid grid-cols-3 gap-5">
                    <button type="button" data-format="pdf" class="export-format-card active flex flex-col items-center justify-center text-center px-5 py-8 cursor-pointer">
                        <div class="w-[74px] h-[84px] mb-4 flex items-center justify-center">
                            <svg viewBox="0 0 80 92" class="w-full h-full drop-shadow-sm">
                                <defs>
                                    <linearGradient id="pdfIconGrad" x1="0" y1="0" x2="0" y2="92" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#D91E18"/>
                                        <stop offset="100%" stop-color="#A61410"/>
                                    </linearGradient>
                                </defs>
                                <path d="M12 4 H52 L70 22 V82 C70 86.4 66.4 90 62 90 H12 C7.6 90 4 86.4 4 82 V12 C4 7.6 7.6 4 12 4 Z" fill="url(#pdfIconGrad)"/>
                                <path d="M52 4 V22 H70 L52 4 Z" fill="#F27975"/>
                                <rect x="24" y="34" width="26" height="3.2" rx="1.6" fill="#FFFFFF" opacity="0.9"/>
                                <rect x="19" y="43" width="36" height="3.2" rx="1.6" fill="#FFFFFF" opacity="0.9"/>
                                <text x="37" y="69" text-anchor="middle" fill="#FFFFFF" font-family="Alexandria, sans-serif" font-weight="800" font-size="18.5" letter-spacing="0.5">PDF</text>
                            </svg>
                        </div>
                        <span class="text-[12px] text-[#989898] leading-snug font-normal">
                            Unduh laporan dalam<br>format PDF
                        </span>
                    </button>

                    <button type="button" data-format="xlsx" class="export-format-card flex flex-col items-center justify-center text-center px-5 py-8 cursor-pointer">
                        <div class="w-[78px] h-[84px] mb-4 flex items-center justify-center">
                            <svg viewBox="0 0 88 92" class="w-full h-full drop-shadow-sm">
                                <rect x="24" y="8" width="54" height="76" rx="6" fill="#21A366"/>
                                <path d="M24 8 H51 V34 H24 Z" fill="#33C481"/>
                                <path d="M51 34 H78 V60 H51 Z" fill="#107C41"/>
                                <path d="M24 60 H51 V84 H24 Z" fill="#185C37"/>
                                <path d="M51 60 H78 V84 H51 Z" fill="#0E4A2B"/>
                                <rect x="8" y="25" width="38" height="42" rx="5" fill="#107C41"/>
                                <text x="27" y="54" text-anchor="middle" fill="#FFFFFF" font-family="Alexandria, sans-serif" font-weight="700" font-size="24">X</text>
                            </svg>
                        </div>
                        <span class="text-[12px] text-[#989898] leading-snug font-normal">
                            Unduh laporan dalam<br>format Excel (.xlsx)
                        </span>
                    </button>

                    <button type="button" data-format="docx" class="export-format-card flex flex-col items-center justify-center text-center px-5 py-8 cursor-pointer">
                        <div class="w-[78px] h-[84px] mb-4 flex items-center justify-center">
                            <svg viewBox="0 0 88 92" class="w-full h-full drop-shadow-sm">
                                <rect x="24" y="8" width="54" height="76" rx="6" fill="#2B7CD3"/>
                                <path d="M24 8 H78 V28 H24 Z" fill="#41A5EE"/>
                                <path d="M24 28 H78 V48 H24 Z" fill="#2B7CD3"/>
                                <path d="M24 48 H78 V66 H24 Z" fill="#185ABD"/>
                                <path d="M24 66 H78 V84 H24 Z" fill="#103F91"/>
                                <rect x="8" y="25" width="38" height="42" rx="5" fill="#185ABD"/>
                                <text x="27" y="54" text-anchor="middle" fill="#FFFFFF" font-family="Alexandria, sans-serif" font-weight="700" font-size="23">W</text>
                            </svg>
                        </div>
                        <span class="text-[12px] text-[#989898] leading-snug font-normal">
                            Unduh laporan dalam<br>format Word (.docx)
                        </span>
                    </button>
                </div>

                <div id="periodePopoverPanel" class="hidden absolute top-[-8px] right-0 w-[445px] bg-white rounded-[20px] shadow-[0_14px_38px_rgba(11,40,82,0.18)] border border-[#F1F5F9] p-5 z-20">
                    <div class="space-y-3">
                        <div id="optSemuaPeriode" class="periode-option-card active px-4 py-3.5 flex items-center gap-3.5 cursor-pointer">
                            <span id="radioSemuaPeriode" class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 notif-dot-grad border border-[#DFB33D]"></span>
                            <div>
                                <div class="text-[12.5px] font-bold text-[#0B2852] leading-tight">Semua Periode</div>
                                <div class="text-[10.5px] text-[#989898] mt-0.5">Tampilkan seluruh data alumni sejak 1965</div>
                            </div>
                        </div>

                        <div id="optRentangTahun" class="periode-option-card px-4 py-3.5 flex items-center gap-3.5 cursor-pointer">
                            <span id="radioRentangTahun" class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 bg-white border border-[#DFB33D]"></span>
                            <div>
                                <div class="text-[12.5px] font-bold text-[#0B2852] leading-tight">Rentang Tahun</div>
                                <div class="text-[10.5px] text-[#989898] mt-0.5">Tentukan tahun awal dan tahun akhir</div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3.5 mt-3.5">
                        <select id="startYearSelect" aria-label="Tahun Awal" class="year-select-box px-4 py-2.5 text-[11.5px] text-[#0B2852] font-normal focus:outline-none focus:border-[#DFB848] cursor-pointer"></select>
                        <select id="endYearSelect" aria-label="Tahun Akhir" class="year-select-box px-4 py-2.5 text-[11.5px] text-[#0B2852] font-normal focus:outline-none focus:border-[#DFB848] cursor-pointer"></select>
                    </div>

                    <div class="flex justify-end mt-4">
                        <button id="applyPeriodeBtn" type="button" class="rounded-full px-6 py-2 text-[11px] font-semibold text-white bg-gradient-to-b from-[#09244B] to-[#17477F] shadow-sm hover:opacity-95 transition cursor-pointer">
                            Terapkan
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between mt-7">
                <div id="exportStatusText" class="text-[11px] text-[#64748B]"></div>
                <div class="flex items-center gap-3">
                    <button id="cancelReportModalBtn" type="button" class="rounded-full px-6 py-2 text-[11.5px] font-semibold text-white bg-gradient-to-b from-[#C81414] to-[#990D0D] shadow-sm hover:opacity-95 transition cursor-pointer">
                        Batal
                    </button>
                    <button id="confirmDownloadReportBtn" type="button" class="rounded-full px-6 py-2 text-[11.5px] font-semibold text-white bg-gradient-to-b from-[#09244B] to-[#17477F] shadow-sm hover:opacity-95 transition cursor-pointer">
                        Unduh
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const formatAngkaId = (val) => {
            if (typeof val === 'number' && Number.isFinite(val)) {
                return Number.isInteger(val)
                    ? val.toLocaleString('id-ID')
                    : val.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 2 });
            }
            return String(val ?? '-');
        };

        const dashboardSummaryData = {
            fakultas: 'Fakultas Teknik Universitas Diponegoro',
            kpi: [
                { label: 'Total Alumni', value: @json($totalAlumniCount), keterangan: 'Seluruh program studi' },
                { label: 'Lulusan 2007', value: @json($lulusan2007Count), keterangan: 'Berdasarkan tahun lulus' },
                { label: 'Program Studi', value: @json($prodiCount), keterangan: 'Aktif di fakultas' },
                { label: 'Data Belum Lengkap', value: @json($belumLengkapCount), keterangan: 'Perlu pemutakhiran data' },
                { label: 'Menunggu Verifikasi', value: @json($menungguVerifikasiCount), keterangan: 'Hasil impor perlu dicek' }
            ],
            prodiStats: @json($prodiRows),
            pulauStats: @json($pulauRows),
            lulusanPerTahun: @json($tahunRows),
            alumniTerbaru: @json($latestRows),
            semuaAlumni: @json($allAlumniReportRows)
        };

        const bellNotifBtn = document.getElementById('bellNotifBtn');
        const bellNotifPopover = document.getElementById('bellNotifPopover');

        bellNotifBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            bellNotifPopover.classList.toggle('hidden');
        });

        bellNotifPopover.addEventListener('click', (e) => {
            e.stopPropagation();
        });

        document.addEventListener('click', () => {
            if (!bellNotifPopover.classList.contains('hidden')) {
                bellNotifPopover.classList.add('hidden');
            }
        });

        const alumniTableBody = document.getElementById('alumniTableBody');
        alumniTableBody.innerHTML = dashboardSummaryData.alumniTerbaru.slice(0, 10).map((row) => {
            const badgeHtml = row.metode === 'Manual'
                ? `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-semibold bg-[#346AA8] text-[#A3CEFF]">
                        <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M20 5H4c-1.1 0-1.99.9-1.99 2L2 17c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm-9 3h2v2h-2V8zm0 3h2v2h-2v-2zM8 8h2v2H8V8zm0 3h2v2H8v-2zm-1 2H5v-2h2v2zm0-3H5V8h2v2zm9 7H8v-2h8v2zm0-4h-2v-2h2v2zm0-3h-2V8h2v2zm3 3h-2v-2h2v2zm0-3h-2V8h2v2z"/></svg>
                        <span>Manual</span>
                   </span>`
                : `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-semibold bg-[#7C6832] text-[#F8D672]">
                        <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM14 13v4h-4v-4H7l5-5 5 5h-3z"/></svg>
                        <span>Impor</span>
                   </span>`;

            const prodiFormatted = row.prodi === 'Perencanaan Wilayah dan Kota'
                ? 'Perencanaan Wilayah dan<br>Kota'
                : row.prodi;

            return `
                <tr class="hover:bg-white/[0.04] transition">
                    <td class="py-3 pl-7 pr-2">
                        <div class="w-8 h-8 rounded-full bg-white font-bold text-[10px] text-[#0B2852] shadow-sm flex items-center justify-center shrink-0">${row.inisial}</div>
                    </td>
                    <td class="py-3 px-3">
                        <div class="font-semibold text-white truncate">${row.nama}</div>
                    </td>
                    <td class="py-3 px-3 text-white/90">${row.nim}</td>
                    <td class="py-3 px-3 text-white leading-snug">${prodiFormatted}</td>
                    <td class="py-3 px-3 text-white/90">${row.tahunLulus}</td>
                    <td class="py-3 px-3">
                        <div class="font-normal text-white truncate">${row.diinputOleh}</div>
                        <div class="text-[10px] text-white/75">${row.tanggalInput}</div>
                    </td>
                    <td class="py-3 pl-3 pr-7">${badgeHtml}</td>
                </tr>
            `;
        }).join('');

        const allNotifications = dashboardSummaryData.prodiStats.map((p) => ({
            title: `Data ${p.prodi} tersinkron`,
            desc: `${formatAngkaId(p.jumlah)} alumni tercatat di database`
        }));

        const notifListContainer = document.getElementById('notifListContainer');
        const toggleNotifBtn = document.getElementById('toggleNotifBtn');
        let showAllNotifs = false;

        function renderNotifications() {
            const visibleList = showAllNotifs ? allNotifications : allNotifications.slice(0, 3);
            notifListContainer.innerHTML = visibleList.map((item) => `
                <div class="notif-item-card px-4 text-white gap-3.5 shrink-0">
                    <span class="w-4 h-4 rounded-full notif-dot-grad shrink-0"></span>
                    <div class="min-w-0 flex flex-col justify-center">
                        <h4 class="text-[10.5px] font-bold notif-title-grad leading-tight">${item.title}</h4>
                        <p class="text-[9.5px] text-white/95 mt-1 leading-[1.35]">${item.desc}</p>
                    </div>
                </div>
            `).join('');

            if (showAllNotifs) {
                notifListContainer.classList.add('is-scrollable');
                toggleNotifBtn.textContent = 'Tutup';
                notifListContainer.scrollTop = 0;
            } else {
                notifListContainer.classList.remove('is-scrollable');
                toggleNotifBtn.textContent = 'Semua';
                notifListContainer.scrollTop = 0;
            }
        }
        renderNotifications();

        toggleNotifBtn.addEventListener('click', () => {
            showAllNotifs = !showAllNotifs;
            renderNotifications();
        });

        document.addEventListener('mousemove', (e) => {
            const kpiCards = document.querySelectorAll('.kpi-card-grad');
            const notifCards = document.querySelectorAll('.notif-item-card');

            kpiCards.forEach((card) => {
                const rect = card.getBoundingClientRect();
                const centerX = rect.left + rect.width / 2;
                const centerY = rect.top + rect.height / 2;
                const dxEdge = Math.max(rect.left - e.clientX, 0, e.clientX - rect.right);
                const dyEdge = Math.max(rect.top - e.clientY, 0, e.clientY - rect.bottom);
                const distFromEdge = Math.hypot(dxEdge, dyEdge);

                if (distFromEdge < 85) {
                    const factor = 1 - (distFromEdge / 85);
                    const normX = (e.clientX - centerX) / (rect.width / 2 + 85);
                    const normY = (e.clientY - centerY) / (rect.height / 2 + 85);
                    card.classList.add('is-near');
                    card.style.transform = `translate3d(${(normX * 4 * factor).toFixed(2)}px, ${((normY * 4 - 2.5) * factor).toFixed(2)}px, 0)`;
                } else if (card.classList.contains('is-near')) {
                    card.classList.remove('is-near');
                    card.style.transform = 'translate3d(0, 0, 0)';
                }
            });

            notifCards.forEach((card) => {
                const rect = card.getBoundingClientRect();
                const centerX = rect.left + rect.width / 2;
                const centerY = rect.top + rect.height / 2;
                const dxEdge = Math.max(rect.left - e.clientX, 0, e.clientX - rect.right);
                const dyEdge = Math.max(rect.top - e.clientY, 0, e.clientY - rect.bottom);
                const distFromEdge = Math.hypot(dxEdge, dyEdge);

                if (distFromEdge < 75) {
                    const factor = 1 - (distFromEdge / 75);
                    const normX = (e.clientX - centerX) / (rect.width / 2 + 75);
                    const normY = (e.clientY - centerY) / (rect.height / 2 + 75);
                    card.classList.add('is-near');
                    card.style.transform = `translate3d(${(normX * 3.5 * factor).toFixed(2)}px, ${((normY * 3 - 2) * factor).toFixed(2)}px, 0)`;
                } else if (card.classList.contains('is-near')) {
                    card.classList.remove('is-near');
                    card.style.transform = 'translate3d(0, 0, 0)';
                }
            });
        });

        const ctxBar = document.getElementById('barChart').getContext('2d');
        const barGrad = ctxBar.createLinearGradient(0, 0, 0, 220);
        barGrad.addColorStop(0, '#09244B');
        barGrad.addColorStop(1, '#16457C');

        const customBarYTicks = [0, 1000, 2000, 3000, 4000, 5000];

        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: dashboardSummaryData.prodiStats.map(p => p.kode),
                datasets: [{
                    label: 'Jumlah Alumni',
                    data: dashboardSummaryData.prodiStats.map(p => p.jumlah),
                    backgroundColor: barGrad,
                    borderRadius: { topLeft: 8, topRight: 8, bottomLeft: 0, bottomRight: 0 },
                    borderSkipped: 'bottom',
                    barPercentage: 0.56,
                    categoryPercentage: 0.84
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0B2852',
                        titleColor: '#FFE18E',
                        bodyColor: '#FFFFFF',
                        cornerRadius: 8,
                        padding: 10,
                        callbacks: {
                            title: (items) => {
                                const idx = items[0].dataIndex;
                                return dashboardSummaryData.prodiStats[idx]?.prodi || '';
                            },
                            label: (ctx) => ` ${formatAngkaId(Number(ctx.raw))} Alumni`
                        }
                    }
                },
                scales: {
                    y: {
                        min: 0,
                        max: 5000,
                        border: { display: false },
                        afterBuildTicks: (axis) => {
                            axis.ticks = customBarYTicks.map(v => ({ value: v }));
                        },
                        ticks: {
                            font: { family: 'Alexandria', size: 11 },
                            color: '#989898',
                            padding: 12,
                            callback: (val) => formatAngkaId(Number(val))
                        },
                        grid: { display: false }
                    },
                    x: {
                        border: { display: false },
                        grid: { display: false },
                        ticks: { autoSkip: false, minRotation: 0, maxRotation: 0, font: { family: 'Alexandria', size: 8, weight: '500' }, color: '#989898', padding: 8 }
                    }
                }
            }
        });

        const ctxDonut = document.getElementById('donutChart').getContext('2d');
        const donutGreyGrad = ctxDonut.createLinearGradient(0, 0, 170, 170);
        donutGreyGrad.addColorStop(0, '#CBD5E1'); donutGreyGrad.addColorStop(1, '#E2E8F0');
        const donutGoldGrad = ctxDonut.createLinearGradient(0, 0, 0, 170);
        donutGoldGrad.addColorStop(0, '#E0B23A'); donutGoldGrad.addColorStop(1, '#F1CB62');
        const donutYellowGrad = ctxDonut.createLinearGradient(0, 0, 0, 170);
        donutYellowGrad.addColorStop(0, '#FFD875'); donutYellowGrad.addColorStop(1, '#FFE8A3');
        const donutLightBlueGrad = ctxDonut.createLinearGradient(0, 0, 0, 170);
        donutLightBlueGrad.addColorStop(0, '#7FB2E8'); donutLightBlueGrad.addColorStop(1, '#A5CCF2');
        const donutMidBlueGrad = ctxDonut.createLinearGradient(0, 0, 0, 170);
        donutMidBlueGrad.addColorStop(0, '#3B76B8'); donutMidBlueGrad.addColorStop(1, '#5C95D6');
        const donutNavyGrad = ctxDonut.createLinearGradient(0, 0, 0, 170);
        donutNavyGrad.addColorStop(0, '#082044'); donutNavyGrad.addColorStop(1, '#16457C');

        const pulauMeta = [...dashboardSummaryData.pulauStats].reverse();

        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: pulauMeta.map(p => p.pulau),
                datasets: [{
                    data: pulauMeta.map(p => p.jumlah),
                    backgroundColor: [donutGreyGrad, donutGoldGrad, donutYellowGrad, donutLightBlueGrad, donutMidBlueGrad, donutNavyGrad],
                    borderWidth: 0,
                    cutout: '60%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                rotation: 90,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0B2852', titleColor: '#FFE18E', bodyColor: '#FFFFFF', cornerRadius: 8, padding: 10,
                        callbacks: { label: (ctx) => ` ${formatAngkaId(Number(pulauMeta[ctx.dataIndex].jumlah))} Alumni (${pulauMeta[ctx.dataIndex].persentase})` }
                    }
                }
            }
        });

        const ctxLine = document.getElementById('lineChart').getContext('2d');
        const lineGoldGrad = ctxLine.createLinearGradient(0, 0, 0, 218);
        lineGoldGrad.addColorStop(0, '#FFE48A');
        lineGoldGrad.addColorStop(1, '#DFB33D');

        const tahunLabels = dashboardSummaryData.lulusanPerTahun.map(t => String(t.tahun));
        const tahunValues = dashboardSummaryData.lulusanPerTahun.map(t => t.jumlah);

        new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: tahunLabels,
                datasets: [{
                    label: 'Jumlah Lulusan',
                    data: tahunValues,
                    borderColor: lineGoldGrad,
                    borderWidth: 2,
                    fill: false,
                    tension: 0.42,
                    clip: false,
                    pointBackgroundColor: lineGoldGrad,
                    pointBorderColor: lineGoldGrad,
                    pointBorderWidth: 0,
                    pointRadius: tahunLabels.length > 25 ? 2 : 3.5,
                    pointHoverRadius: 5.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { left: 2, right: 8, top: 6, bottom: 0 } },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0B2852',
                        titleColor: '#FFE18E',
                        bodyColor: '#FFFFFF',
                        cornerRadius: 8,
                        padding: 10,
                        callbacks: {
                            label: (ctx) => ` ${formatAngkaId(Number(ctx.raw))} Lulusan`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        ticks: {
                            align: 'center',
                            font: { family: 'Alexandria', size: 11 },
                            color: '#989898',
                            padding: 10,
                            callback: (val) => formatAngkaId(Number(val))
                        },
                        grid: { color: '#989898', lineWidth: 0.7 }
                    },
                    x: {
                        offset: false,
                        border: { display: false },
                        grid: { display: false },
                        ticks: {
                            autoSkip: false,
                            maxRotation: 0,
                            minRotation: 0,
                            align: 'center',
                            font: { family: 'Alexandria', size: 10.5 },
                            color: '#989898',
                            padding: 8,
                            callback: function(val, index) {
                                const yr = Number(this.getLabelForValue(val));
                                if (index === tahunLabels.length - 1 || yr === 2007) return '2007';
                                if (yr === 1965) return '1965';
                                if (yr <= 2001 && (yr - 1965) % 6 === 0) return String(yr);
                                return '';
                            }
                        }
                    }
                }
            }
        });

        const reportModalBackdrop = document.getElementById('reportModalBackdrop');
        const openReportModalBtn = document.getElementById('openReportModalBtn');
        const cancelReportModalBtn = document.getElementById('cancelReportModalBtn');
        const confirmDownloadReportBtn = document.getElementById('confirmDownloadReportBtn');
        const formatCards = document.querySelectorAll('.export-format-card');

        const togglePeriodePanelBtn = document.getElementById('togglePeriodePanelBtn');
        const periodePopoverPanel = document.getElementById('periodePopoverPanel');
        const periodeChevron = document.getElementById('periodeChevron');
        const periodeButtonLabel = document.getElementById('periodeButtonLabel');

        const optSemuaPeriode = document.getElementById('optSemuaPeriode');
        const optRentangTahun = document.getElementById('optRentangTahun');
        const radioSemuaPeriode = document.getElementById('radioSemuaPeriode');
        const radioRentangTahun = document.getElementById('radioRentangTahun');
        const startYearSelect = document.getElementById('startYearSelect');
        const endYearSelect = document.getElementById('endYearSelect');
        const applyPeriodeBtn = document.getElementById('applyPeriodeBtn');
        const exportStatusText = document.getElementById('exportStatusText');

        let selectedFormat = 'pdf';
        let periodeMode = 'all';
        let appliedStartYear = 1965;
        let appliedEndYear = 2007;

        for (let year = 1965; year <= 2007; year++) {
            const opt1 = document.createElement('option');
            opt1.value = year;
            opt1.textContent = year;
            if (year === 1965) opt1.selected = true;
            startYearSelect.appendChild(opt1);

            const opt2 = document.createElement('option');
            opt2.value = year;
            opt2.textContent = year;
            if (year === 2007) opt2.selected = true;
            endYearSelect.appendChild(opt2);
        }

        function updatePeriodeOptionUI(mode) {
            periodeMode = mode;
            if (mode === 'all') {
                optSemuaPeriode.classList.add('active');
                optRentangTahun.classList.remove('active');
                radioSemuaPeriode.className = 'w-5 h-5 rounded-full flex items-center justify-center shrink-0 notif-dot-grad border border-[#DFB33D]';
                radioRentangTahun.className = 'w-5 h-5 rounded-full flex items-center justify-center shrink-0 bg-white border border-[#DFB33D]';
                startYearSelect.disabled = true;
                endYearSelect.disabled = true;
                startYearSelect.classList.add('opacity-60');
                endYearSelect.classList.add('opacity-60');
            } else {
                optRentangTahun.classList.add('active');
                optSemuaPeriode.classList.remove('active');
                radioRentangTahun.className = 'w-5 h-5 rounded-full flex items-center justify-center shrink-0 notif-dot-grad border border-[#DFB33D]';
                radioSemuaPeriode.className = 'w-5 h-5 rounded-full flex items-center justify-center shrink-0 bg-white border border-[#DFB33D]';
                startYearSelect.disabled = false;
                endYearSelect.disabled = false;
                startYearSelect.classList.remove('opacity-60');
                endYearSelect.classList.remove('opacity-60');
            }
        }
        updatePeriodeOptionUI('all');

        function openReportModal() {
            exportStatusText.textContent = '';
            reportModalBackdrop.classList.remove('hidden');
            reportModalBackdrop.classList.add('flex');
        }

        openReportModalBtn.addEventListener('click', openReportModal);
        document.querySelectorAll('[data-open-laporan="true"]').forEach((el) => {
            el.addEventListener('click', (e) => {
                e.preventDefault();
                openReportModal();
            });
        });

        function closeReportModal() {
            reportModalBackdrop.classList.add('hidden');
            reportModalBackdrop.classList.remove('flex');
            periodePopoverPanel.classList.add('hidden');
            periodeChevron.classList.remove('rotate-180');
        }

        cancelReportModalBtn.addEventListener('click', closeReportModal);
        reportModalBackdrop.addEventListener('click', (e) => {
            if (e.target === reportModalBackdrop) closeReportModal();
        });

        formatCards.forEach((card) => {
            card.addEventListener('click', () => {
                formatCards.forEach(c => c.classList.remove('active'));
                card.classList.add('active');
                selectedFormat = card.dataset.format;
                exportStatusText.textContent = '';
            });
        });

        togglePeriodePanelBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = periodePopoverPanel.classList.contains('hidden');
            if (isHidden) {
                periodePopoverPanel.classList.remove('hidden');
                periodeChevron.classList.add('rotate-180');
            } else {
                periodePopoverPanel.classList.add('hidden');
                periodeChevron.classList.remove('rotate-180');
            }
        });

        periodePopoverPanel.addEventListener('click', (e) => {
            e.stopPropagation();
        });

        optSemuaPeriode.addEventListener('click', () => updatePeriodeOptionUI('all'));
        optRentangTahun.addEventListener('click', () => updatePeriodeOptionUI('range'));

        applyPeriodeBtn.addEventListener('click', () => {
            let y1 = parseInt(startYearSelect.value, 10);
            let y2 = parseInt(endYearSelect.value, 10);
            if (y1 > y2) {
                const temp = y1;
                y1 = y2;
                y2 = temp;
                startYearSelect.value = y1;
                endYearSelect.value = y2;
            }
            appliedStartYear = y1;
            appliedEndYear = y2;

            if (periodeMode === 'all') {
                periodeButtonLabel.textContent = 'Semua Periode';
            } else {
                periodeButtonLabel.textContent = `${appliedStartYear} - ${appliedEndYear}`;
            }

            periodePopoverPanel.classList.add('hidden');
            periodeChevron.classList.remove('rotate-180');
            exportStatusText.textContent = `Filter periode aktif: ${periodeButtonLabel.textContent}`;
        });

        function getFilteredReportData() {
            const isRange = periodeMode === 'range';
            const labelPeriode = !isRange
                ? 'Semua Periode (1965 - 2007)'
                : `Rentang Tahun ${appliedStartYear} - ${appliedEndYear}`;

            const filteredLulusanTahunan = !isRange
                ? dashboardSummaryData.lulusanPerTahun
                : dashboardSummaryData.lulusanPerTahun.filter(
                    t => Number(t.tahun) >= appliedStartYear && Number(t.tahun) <= appliedEndYear
                );

            const sourceAlumni = dashboardSummaryData.semuaAlumni.length > 0
                ? dashboardSummaryData.semuaAlumni
                : dashboardSummaryData.alumniTerbaru;

            const filteredAlumni = (!isRange
                ? sourceAlumni
                : sourceAlumni.filter(
                    a => typeof a.tahunLulus === 'number' && a.tahunLulus >= appliedStartYear && a.tahunLulus <= appliedEndYear
                )).filter(a => a && String(a.nama || '').trim() !== '');

            const allTotal = Number(dashboardSummaryData.kpi[0]?.value ?? 0);
            const periodTotalFromYears = filteredLulusanTahunan.reduce((sum, item) => sum + Number(item.jumlah || 0), 0);
            const effectiveTotal = !isRange ? allTotal : (filteredAlumni.length > 0 ? filteredAlumni.length : periodTotalFromYears);
            const ratio = (!isRange || allTotal <= 0) ? 1 : (effectiveTotal / allTotal);

            const lulusan2007Filtered = (!isRange || (2007 >= appliedStartYear && 2007 <= appliedEndYear))
                ? Number(dashboardSummaryData.kpi[1]?.value ?? 0)
                : 0;

            const filteredKpi = [
                {
                    label: 'Total Alumni',
                    value: effectiveTotal,
                    keterangan: isRange ? `Periode ${appliedStartYear} - ${appliedEndYear}` : 'Seluruh program studi'
                },
                {
                    label: 'Lulusan 2007',
                    value: lulusan2007Filtered,
                    keterangan: isRange ? `Tercakup dalam ${appliedStartYear} - ${appliedEndYear}` : 'Berdasarkan tahun lulus'
                },
                {
                    label: 'Program Studi',
                    value: Number(dashboardSummaryData.kpi[2]?.value ?? 0),
                    keterangan: 'Aktif di fakultas'
                },
                {
                    label: 'Data Belum Lengkap',
                    value: Math.round(Number(dashboardSummaryData.kpi[3]?.value ?? 0) * ratio),
                    keterangan: isRange ? `Periode ${appliedStartYear} - ${appliedEndYear}` : 'Perlu pemutakhiran data'
                },
                {
                    label: 'Menunggu Verifikasi',
                    value: Math.round(Number(dashboardSummaryData.kpi[4]?.value ?? 0) * ratio),
                    keterangan: isRange ? `Periode ${appliedStartYear} - ${appliedEndYear}` : 'Hasil impor perlu dicek'
                }
            ];

            const filteredProdiStats = dashboardSummaryData.prodiStats.map(p => {
                if (!isRange) return { ...p, jumlah: Number(p.jumlah) };
                const exactCount = filteredAlumni.filter(a => a.prodi === p.prodi).length;
                return {
                    ...p,
                    jumlah: filteredAlumni.length > 0 ? exactCount : Math.round(Number(p.jumlah) * ratio)
                };
            });

            const totalBaseForPct = filteredProdiStats.reduce((s, x) => s + x.jumlah, 0) || 1;
            const filteredPulauStats = dashboardSummaryData.pulauStats.map(pl => {
                if (!isRange) return { ...pl, jumlah: Number(pl.jumlah) };
                const exactPulau = filteredAlumni.filter(a => (a.pulau || 'Tidak Diketahui') === pl.pulau).length;
                const jml = filteredAlumni.length > 0 ? exactPulau : Math.round(Number(pl.jumlah) * ratio);
                return {
                    ...pl,
                    jumlah: jml,
                    persentase: `${Math.round((jml / totalBaseForPct) * 100)}%`
                };
            });

            return {
                labelPeriode,
                tanggalCetak: new Date().toLocaleDateString('id-ID', {
                    day: '2-digit', month: 'long', year: 'numeric'
                }),
                kpi: filteredKpi,
                prodiStats: filteredProdiStats,
                pulauStats: filteredPulauStats,
                lulusanTahunan: filteredLulusanTahunan,
                alumni: filteredAlumni
            };
        }

        function triggerBlobDownload(blob, filename) {
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        }

        function generatePDFReport(data) {
            if (!window.jspdf || !window.jspdf.jsPDF) {
                throw new Error('Library jsPDF gagal dimuat.');
            }
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

            const navyPrimary = [11, 40, 82];
            const goldAccent = [255, 225, 142];
            const goldLine = [223, 184, 72];
            const zebraRow = [246, 249, 253];
            const borderSoft = [218, 226, 238];

            doc.setFillColor(...navyPrimary);
            doc.rect(0, 0, 210, 33, 'F');
            doc.setFillColor(...goldLine);
            doc.rect(0, 33, 210, 2, 'F');

            doc.setTextColor(...goldAccent);
            doc.setFontSize(9.5);
            doc.setFont('helvetica', 'bold');
            doc.text('UNIVERSITAS DIPONEGORO', 14, 12.5);

            doc.setTextColor(255, 255, 255);
            doc.setFontSize(14.5);
            doc.text('LAPORAN DATA ALUMNI FAKULTAS TEKNIK', 14, 20.5);

            doc.setFontSize(8.8);
            doc.setFont('helvetica', 'normal');
            doc.setTextColor(220, 232, 248);
            doc.text(`Periode: ${data.labelPeriode}   -   Dicetak pada: ${data.tanggalCetak}`, 14, 27.5);

            const unifiedTableStyle = {
                theme: 'plain',
                headStyles: {
                    fillColor: navyPrimary,
                    textColor: goldAccent,
                    fontStyle: 'bold',
                    fontSize: 9,
                    cellPadding: { top: 3.2, right: 4, bottom: 3.2, left: 4 },
                    lineWidth: 0
                },
                bodyStyles: {
                    fontSize: 8.5,
                    textColor: [11, 40, 82],
                    cellPadding: { top: 2.8, right: 4, bottom: 2.8, left: 4 },
                    lineColor: borderSoft,
                    lineWidth: { bottom: 0.2 }
                },
                alternateRowStyles: {
                    fillColor: zebraRow
                },
                margin: { left: 14, right: 14 }
            };

            doc.setTextColor(...navyPrimary);
            doc.setFontSize(11);
            doc.setFont('helvetica', 'bold');
            doc.text(`1. Ringkasan Statistik Utama (KPI) - ${data.labelPeriode}`, 14, 44);

            doc.autoTable({
                ...unifiedTableStyle,
                startY: 47,
                head: [['Indikator', 'Jumlah', 'Keterangan']],
                body: data.kpi.map(item => [item.label, formatAngkaId(item.value), item.keterangan]),
                columnStyles: {
                    0: { fontStyle: 'bold', cellWidth: 65 },
                    1: { halign: 'center', fontStyle: 'bold', cellWidth: 32 },
                    2: { cellWidth: 85 }
                }
            });

            let nextY = doc.lastAutoTable.finalY + 9;
            doc.setFontSize(11);
            doc.setFont('helvetica', 'bold');
            doc.setTextColor(...navyPrimary);
            doc.text('2. Jumlah Alumni per Program Studi', 14, nextY);

            doc.autoTable({
                ...unifiedTableStyle,
                startY: nextY + 3,
                head: [['Kode', 'Program Studi', 'Jumlah Alumni']],
                body: data.prodiStats.map(p => [p.kode, p.prodi, formatAngkaId(p.jumlah)]),
                columnStyles: {
                    0: { fontStyle: 'bold', cellWidth: 42 },
                    1: { cellWidth: 100 },
                    2: { halign: 'center', fontStyle: 'bold', cellWidth: 40 }
                }
            });

            nextY = doc.lastAutoTable.finalY + 9;
            doc.setFontSize(11);
            doc.setFont('helvetica', 'bold');
            doc.setTextColor(...navyPrimary);
            doc.text('3. Sebaran Pulau Asal Alumni', 14, nextY);

            doc.autoTable({
                ...unifiedTableStyle,
                startY: nextY + 3,
                head: [['Pulau Asal', 'Jumlah Alumni', 'Persentase']],
                body: data.pulauStats.map(pl => [pl.pulau, formatAngkaId(pl.jumlah), pl.persentase]),
                columnStyles: {
                    0: { fontStyle: 'bold', cellWidth: 72 },
                    1: { halign: 'center', fontStyle: 'bold', cellWidth: 55 },
                    2: { halign: 'center', fontStyle: 'bold', cellWidth: 55 }
                }
            });

            doc.addPage();
            doc.setFillColor(...navyPrimary);
            doc.rect(0, 0, 210, 16, 'F');
            doc.setFillColor(...goldLine);
            doc.rect(0, 16, 210, 1.5, 'F');

            doc.setTextColor(...goldAccent);
            doc.setFontSize(9.5);
            doc.setFont('helvetica', 'bold');
            doc.text(`UNIVERSITAS DIPONEGORO  -  LAPORAN DATA ALUMNI (${data.labelPeriode.toUpperCase()})`, 14, 10.5);

            doc.setFontSize(11);
            doc.setFont('helvetica', 'bold');
            doc.setTextColor(...navyPrimary);
            doc.text(`4. Daftar Data Alumni (${data.labelPeriode})`, 14, 26);

            const alumniRows = data.alumni.length > 0
                ? data.alumni.map((a, idx) => [
                    String(idx + 1),
                    String(a.nama ?? '-'),
                    String(a.nim ?? '-'),
                    String(a.prodi ?? '-'),
                    String(a.tahunLulus ?? '-'),
                    String(a.diinputOleh ?? '-'),
                    String(a.metode ?? '-')
                ])
                : [['-', `Tidak ada data alumni untuk ${data.labelPeriode}`, '-', '-', '-', '-', '-']];

            doc.autoTable({
                ...unifiedTableStyle,
                startY: 29,
                head: [['No', 'Nama Alumni', 'NIM', 'Program Studi', 'Lulus', 'Diinput Oleh', 'Metode']],
                body: alumniRows,
                headStyles: {
                    ...unifiedTableStyle.headStyles,
                    fontSize: 8,
                    cellPadding: { top: 3, right: 2.5, bottom: 3, left: 2.5 }
                },
                bodyStyles: {
                    ...unifiedTableStyle.bodyStyles,
                    fontSize: 7.8,
                    cellPadding: { top: 2.6, right: 2.5, bottom: 2.6, left: 2.5 }
                },
                columnStyles: {
                    0: { halign: 'center', cellWidth: 14 },
                    1: { fontStyle: 'bold', cellWidth: 33 },
                    2: { cellWidth: 31 },
                    3: { cellWidth: 46 },
                    4: { halign: 'center', cellWidth: 14 },
                    5: { cellWidth: 26 },
                    6: { halign: 'center', fontStyle: 'bold', cellWidth: 16 }
                }
            });

            const fileSlug = periodeMode === 'all' ? 'Semua_Periode' : `${appliedStartYear}_${appliedEndYear}`;
            doc.save(`Laporan_Alumni_FT_UNDIP_${fileSlug}.pdf`);
        }

        function generateExcelReport(data) {
            if (typeof XLSX === 'undefined') {
                throw new Error('Library XLSX gagal dimuat.');
            }
            const wb = XLSX.utils.book_new();

            const borderThin = {
                top: { style: 'thin', color: { rgb: 'CBD5E1' } },
                bottom: { style: 'thin', color: { rgb: 'CBD5E1' } },
                left: { style: 'thin', color: { rgb: 'CBD5E1' } },
                right: { style: 'thin', color: { rgb: 'CBD5E1' } }
            };

            const styleTitleBanner = {
                font: { name: 'Calibri', sz: 13, bold: true, color: { rgb: 'FFE18E' } },
                fill: { fgColor: { rgb: '0B2852' } },
                alignment: { vertical: 'center', horizontal: 'left', indent: 1 }
            };

            const styleSubBanner = {
                font: { name: 'Calibri', sz: 10, italic: true, color: { rgb: 'FFFFFF' } },
                fill: { fgColor: { rgb: '17477F' } },
                alignment: { vertical: 'center', horizontal: 'left', indent: 1 }
            };

            const styleSectionHeader = {
                font: { name: 'Calibri', sz: 11, bold: true, color: { rgb: '0B2852' } },
                fill: { fgColor: { rgb: 'DCE8F8' } },
                border: borderThin,
                alignment: { vertical: 'center', horizontal: 'left', indent: 1 }
            };

            const styleTableHeadLeft = {
                font: { name: 'Calibri', sz: 10, bold: true, color: { rgb: 'FFE18E' } },
                fill: { fgColor: { rgb: '0B2852' } },
                border: borderThin,
                alignment: { vertical: 'center', horizontal: 'left', indent: 1, wrapText: true }
            };

            const styleTableHeadCenter = {
                font: { name: 'Calibri', sz: 10, bold: true, color: { rgb: 'FFE18E' } },
                fill: { fgColor: { rgb: '0B2852' } },
                border: borderThin,
                alignment: { vertical: 'center', horizontal: 'center', wrapText: true }
            };

            const styleTotalLeft = {
                font: { name: 'Calibri', sz: 10, bold: true, color: { rgb: '0B2852' } },
                fill: { fgColor: { rgb: 'EEF4FC' } },
                border: borderThin,
                alignment: { vertical: 'center', horizontal: 'left', indent: 1 }
            };

            const styleTotalNum = {
                font: { name: 'Calibri', sz: 10, bold: true, color: { rgb: '0B2852' } },
                fill: { fgColor: { rgb: 'EEF4FC' } },
                border: borderThin,
                alignment: { vertical: 'center', horizontal: 'center' },
                numFmt: '#,##0'
            };

            const styleCellLeft = (isAlt = false, isBold = false) => ({
                font: { name: 'Calibri', sz: 10, bold: isBold, color: { rgb: '0B2852' } },
                fill: { fgColor: { rgb: isAlt ? 'F8FAFC' : 'FFFFFF' } },
                border: borderThin,
                alignment: { vertical: 'center', horizontal: 'left', indent: 1, wrapText: true }
            });

            const styleCellCenter = (isAlt = false, isBold = false, numFmt = null) => ({
                font: { name: 'Calibri', sz: 10, bold: isBold, color: { rgb: '0B2852' } },
                fill: { fgColor: { rgb: isAlt ? 'F8FAFC' : 'FFFFFF' } },
                border: borderThin,
                alignment: { vertical: 'center', horizontal: 'center', wrapText: true },
                ...(numFmt ? { numFmt } : {})
            });

            const ws1Data = [];
            const ws1Merges = [];
            const ws1Rows = [];

            const pushBannerRows = (titleText) => {
                ws1Data.push([
                    { v: titleText, s: styleTitleBanner },
                    { v: '', s: styleTitleBanner },
                    { v: '', s: styleTitleBanner }
                ]);
                ws1Merges.push({ s: { r: ws1Data.length - 1, c: 0 }, e: { r: ws1Data.length - 1, c: 2 } });
                ws1Rows.push({ hpt: 28 });

                ws1Data.push([
                    { v: `Periode: ${data.labelPeriode}   |   Tanggal Unduh: ${data.tanggalCetak}`, s: styleSubBanner },
                    { v: '', s: styleSubBanner },
                    { v: '', s: styleSubBanner }
                ]);
                ws1Merges.push({ s: { r: ws1Data.length - 1, c: 0 }, e: { r: ws1Data.length - 1, c: 2 } });
                ws1Rows.push({ hpt: 21 });

                ws1Data.push([]);
                ws1Rows.push({ hpt: 10 });
            };

            const pushSectionTitle = (sectionText) => {
                ws1Data.push([
                    { v: sectionText, s: styleSectionHeader },
                    { v: '', s: styleSectionHeader },
                    { v: '', s: styleSectionHeader }
                ]);
                ws1Merges.push({ s: { r: ws1Data.length - 1, c: 0 }, e: { r: ws1Data.length - 1, c: 2 } });
                ws1Rows.push({ hpt: 23 });
            };

            pushBannerRows('LAPORAN DATA ALUMNI FAKULTAS TEKNIK - UNIVERSITAS DIPONEGORO');

            pushSectionTitle(`1. RINGKASAN STATISTIK UTAMA (KPI) - ${data.labelPeriode.toUpperCase()}`);
            ws1Data.push([
                { v: 'Indikator KPI', s: styleTableHeadLeft },
                { v: 'Jumlah', s: styleTableHeadCenter },
                { v: 'Keterangan', s: styleTableHeadLeft }
            ]);
            ws1Rows.push({ hpt: 22 });

            data.kpi.forEach((k, i) => {
                ws1Data.push([
                    { v: k.label, s: styleCellLeft(i % 2 === 1, true) },
                    { v: Number(k.value || 0), t: 'n', s: styleCellCenter(i % 2 === 1, true, '#,##0') },
                    { v: k.keterangan, s: styleCellLeft(i % 2 === 1, false) }
                ]);
                ws1Rows.push({ hpt: 20 });
            });

            ws1Data.push([]);
            ws1Rows.push({ hpt: 12 });

            pushSectionTitle('2. JUMLAH ALUMNI PER PROGRAM STUDI');
            ws1Data.push([
                { v: 'Kode Prodi', s: styleTableHeadLeft },
                { v: 'Program Studi', s: styleTableHeadLeft },
                { v: 'Jumlah Alumni', s: styleTableHeadCenter }
            ]);
            ws1Rows.push({ hpt: 22 });

            const prodiStartRow = ws1Data.length + 1;
            data.prodiStats.forEach((p, i) => {
                ws1Data.push([
                    { v: p.kode, s: styleCellLeft(i % 2 === 1, true) },
                    { v: p.prodi, s: styleCellLeft(i % 2 === 1, false) },
                    { v: Number(p.jumlah || 0), t: 'n', s: styleCellCenter(i % 2 === 1, true, '#,##0') }
                ]);
                ws1Rows.push({ hpt: 20 });
            });
            const prodiEndRow = ws1Data.length;
            const totalProdiAlumni = data.prodiStats.reduce((sum, p) => sum + Number(p.jumlah || 0), 0);

            ws1Data.push([
                { v: 'TOTAL', s: styleTotalLeft },
                { v: 'Seluruh Program Studi', s: styleTotalLeft },
                { v: totalProdiAlumni, f: `SUM(C${prodiStartRow}:C${prodiEndRow})`, t: 'n', s: styleTotalNum }
            ]);
            ws1Rows.push({ hpt: 21 });

            ws1Data.push([]);
            ws1Rows.push({ hpt: 12 });

            pushSectionTitle('3. SEBARAN PULAU ASAL ALUMNI');
            ws1Data.push([
                { v: 'Pulau Asal', s: styleTableHeadLeft },
                { v: 'Jumlah Alumni', s: styleTableHeadCenter },
                { v: 'Persentase', s: styleTableHeadCenter }
            ]);
            ws1Rows.push({ hpt: 22 });

            const pulauStartRow = ws1Data.length + 1;
            data.pulauStats.forEach((pl, i) => {
                ws1Data.push([
                    { v: pl.pulau, s: styleCellLeft(i % 2 === 1, true) },
                    { v: Number(pl.jumlah || 0), t: 'n', s: styleCellCenter(i % 2 === 1, true, '#,##0') },
                    { v: pl.persentase, s: styleCellCenter(i % 2 === 1, false) }
                ]);
                ws1Rows.push({ hpt: 20 });
            });
            const pulauEndRow = ws1Data.length;
            const totalPulauAlumni = data.pulauStats.reduce((sum, pl) => sum + Number(pl.jumlah || 0), 0);

            ws1Data.push([
                { v: 'TOTAL', s: styleTotalLeft },
                { v: totalPulauAlumni, f: `SUM(B${pulauStartRow}:B${pulauEndRow})`, t: 'n', s: styleTotalNum },
                { v: '100%', s: styleTotalNum }
            ]);
            ws1Rows.push({ hpt: 21 });

            const wsSummary = XLSX.utils.aoa_to_sheet(ws1Data);
            wsSummary['!merges'] = ws1Merges;
            wsSummary['!rows'] = ws1Rows;
            wsSummary['!cols'] = [{ wch: 28 }, { wch: 42 }, { wch: 36 }];
            XLSX.utils.book_append_sheet(wb, wsSummary, 'Ringkasan Dashboard');

            const wsYearData = [
                [
                    { v: `REKAP JUMLAH LULUSAN PER TAHUN (${data.labelPeriode.toUpperCase()})`, s: styleTitleBanner },
                    { v: '', s: styleTitleBanner }
                ],
                [
                    { v: `Dicetak pada: ${data.tanggalCetak}`, s: styleSubBanner },
                    { v: '', s: styleSubBanner }
                ],
                [],
                [
                    { v: 'Tahun Lulus', s: styleTableHeadLeft },
                    { v: 'Jumlah Lulusan', s: styleTableHeadCenter }
                ],
                ...(data.lulusanTahunan.length > 0
                    ? data.lulusanTahunan.map((t, idx) => [
                        { v: Number(t.tahun), t: 'n', s: styleCellLeft(idx % 2 === 1, true, '0') },
                        { v: Number(t.jumlah || 0), t: 'n', s: styleCellCenter(idx % 2 === 1, false, '#,##0') }
                    ])
                    : [[
                        { v: '-', s: styleCellLeft(false) },
                        { v: 'Tidak ada data pada rentang tahun ini', s: styleCellLeft(false, true) }
                    ]])
            ];

            const wsYearly = XLSX.utils.aoa_to_sheet(wsYearData);
            wsYearly['!merges'] = [
                { s: { r: 0, c: 0 }, e: { r: 0, c: 1 } },
                { s: { r: 1, c: 0 }, e: { r: 1, c: 1 } }
            ];
            wsYearly['!rows'] = [
                { hpt: 28 },
                { hpt: 21 },
                { hpt: 10 },
                { hpt: 22 },
                ...Array(Math.max(data.lulusanTahunan.length, 1)).fill({ hpt: 20 })
            ];
            wsYearly['!cols'] = [{ wch: 24 }, { wch: 28 }];
            XLSX.utils.book_append_sheet(wb, wsYearly, 'Lulusan per Tahun');

            const alumniCols = ['No', 'Nama Alumni', 'NIM', 'Program Studi', 'Tahun Lulus', 'Pulau Asal', 'Diinput Oleh', 'Tanggal Input', 'Metode'];
            const ws2Data = [
                alumniCols.map((_, idx) => ({
                    v: idx === 0 ? 'LAPORAN DATA ALUMNI FAKULTAS TEKNIK - UNIVERSITAS DIPONEGORO' : '',
                    s: styleTitleBanner
                })),
                alumniCols.map((_, idx) => ({
                    v: idx === 0 ? `Daftar Data Alumni (${data.labelPeriode})   |   Total: ${formatAngkaId(data.alumni.length)} Alumni   |   Tanggal Unduh: ${data.tanggalCetak}` : '',
                    s: styleSubBanner
                })),
                [],
                alumniCols.map((col, idx) => ({
                    v: col,
                    s: [0, 4, 7, 8].includes(idx) ? styleTableHeadCenter : styleTableHeadLeft
                })),
                ...(data.alumni.length > 0
                    ? data.alumni.map((a, idx) => {
                        const alt = idx % 2 === 1;
                        return [
                            { v: idx + 1, t: 'n', s: styleCellCenter(alt, false, '#,##0') },
                            { v: a.nama, s: styleCellLeft(alt, true) },
                            { v: String(a.nim), t: 's', s: styleCellLeft(alt, false) },
                            { v: a.prodi, s: styleCellLeft(alt, false) },
                            { v: a.tahunLulus, t: typeof a.tahunLulus === 'number' ? 'n' : 's', s: styleCellCenter(alt, true, '0') },
                            { v: a.pulau, s: styleCellLeft(alt, false) },
                            { v: a.diinputOleh, s: styleCellLeft(alt, false) },
                            { v: a.tanggalInput, s: styleCellCenter(alt, false) },
                            { v: a.metode, s: styleCellCenter(alt, true) }
                        ];
                    })
                    : [[
                        { v: '-', s: styleCellCenter(false) },
                        { v: `Tidak ada data alumni untuk ${data.labelPeriode}`, s: styleCellLeft(false, true) },
                        ...Array(7).fill({ v: '-', s: styleCellLeft(false) })
                    ]])
            ];

            const wsAlumni = XLSX.utils.aoa_to_sheet(ws2Data);
            wsAlumni['!merges'] = [
                { s: { r: 0, c: 0 }, e: { r: 0, c: 8 } },
                { s: { r: 1, c: 0 }, e: { r: 1, c: 8 } }
            ];
            wsAlumni['!rows'] = [
                { hpt: 28 },
                { hpt: 21 },
                { hpt: 10 },
                { hpt: 22 },
                ...Array(Math.max(data.alumni.length, 1)).fill({ hpt: 20 })
            ];
            wsAlumni['!cols'] = [
                { wch: 7 }, { wch: 28 }, { wch: 20 }, { wch: 34 },
                { wch: 14 }, { wch: 18 }, { wch: 22 }, { wch: 16 }, { wch: 14 }
            ];
            XLSX.utils.book_append_sheet(wb, wsAlumni, 'Data Alumni');

            const fileSlug = periodeMode === 'all' ? 'Semua_Periode' : `${appliedStartYear}_${appliedEndYear}`;
            XLSX.writeFile(wb, `Laporan_Alumni_FT_UNDIP_${fileSlug}.xlsx`);
        }

        async function generateWordReport(data) {
            if (!window.docx) {
                throw new Error('Library docx gagal dimuat.');
            }
            const { Document, Packer, Paragraph, TextRun, Table, TableRow, TableCell, WidthType, AlignmentType, ShadingType } = window.docx;

            const makeCell = (text, bold = false, fillHex = null, colorHex = '0B2852') => {
                return new TableCell({
                    shading: fillHex ? { fill: fillHex, type: ShadingType.CLEAR } : undefined,
                    children: [
                        new Paragraph({
                            children: [
                                new TextRun({
                                    text: formatAngkaId(text),
                                    bold: bold,
                                    color: colorHex,
                                    font: 'Calibri',
                                    size: 20
                                })
                            ]
                        })
                    ]
                });
            };

            const kpiTable = new Table({
                width: { size: 100, type: WidthType.PERCENTAGE },
                rows: [
                    new TableRow({
                        children: [
                            makeCell('Indikator KPI', true, '0B2852', 'FFE18E'),
                            makeCell('Jumlah', true, '0B2852', 'FFE18E'),
                            makeCell('Keterangan', true, '0B2852', 'FFE18E')
                        ]
                    }),
                    ...data.kpi.map(k => new TableRow({
                        children: [makeCell(k.label, true), makeCell(k.value), makeCell(k.keterangan)]
                    }))
                ]
            });

            const prodiTable = new Table({
                width: { size: 100, type: WidthType.PERCENTAGE },
                rows: [
                    new TableRow({
                        children: [
                            makeCell('Kode', true, '0B2852', 'FFE18E'),
                            makeCell('Program Studi', true, '0B2852', 'FFE18E'),
                            makeCell('Jumlah Alumni', true, '0B2852', 'FFE18E')
                        ]
                    }),
                    ...data.prodiStats.map(p => new TableRow({
                        children: [makeCell(p.kode), makeCell(p.prodi), makeCell(p.jumlah)]
                    }))
                ]
            });

            const alumniTableRows = [
                new TableRow({
                    children: [
                        makeCell('Nama Alumni', true, '0B2852', 'FFE18E'),
                        makeCell('NIM', true, '0B2852', 'FFE18E'),
                        makeCell('Program Studi', true, '0B2852', 'FFE18E'),
                        makeCell('Tahun Lulus', true, '0B2852', 'FFE18E'),
                        makeCell('Metode', true, '0B2852', 'FFE18E')
                    ]
                }),
                ...(data.alumni.length > 0
                    ? data.alumni.map(a => new TableRow({
                        children: [
                            makeCell(a.nama, true),
                            makeCell(a.nim),
                            makeCell(a.prodi),
                            makeCell(String(a.tahunLulus)),
                            makeCell(a.metode)
                        ]
                    }))
                    : [new TableRow({
                        children: [
                            makeCell(`Tidak ada data untuk ${data.labelPeriode}`),
                            makeCell('-'), makeCell('-'), makeCell('-'), makeCell('-')
                        ]
                    })])
            ];

            const alumniTable = new Table({
                width: { size: 100, type: WidthType.PERCENTAGE },
                rows: alumniTableRows
            });

            const doc = new Document({
                sections: [{
                    children: [
                        new Paragraph({
                            alignment: AlignmentType.LEFT,
                            children: [
                                new TextRun({ text: 'UNIVERSITAS DIPONEGORO', bold: true, color: 'DFB848', size: 22, font: 'Calibri' })
                            ]
                        }),
                        new Paragraph({
                            spacing: { after: 100 },
                            children: [
                                new TextRun({ text: 'LAPORAN DATA ALUMNI FAKULTAS TEKNIK', bold: true, color: '0B2852', size: 32, font: 'Calibri' })
                            ]
                        }),
                        new Paragraph({
                            spacing: { after: 240 },
                            children: [
                                new TextRun({ text: `Periode: ${data.labelPeriode}  |  Tanggal Cetak: ${data.tanggalCetak}`, color: '64748B', size: 20, font: 'Calibri' })
                            ]
                        }),
                        new Paragraph({
                            spacing: { before: 120, after: 100 },
                            children: [new TextRun({ text: '1. Ringkasan Statistik Utama (KPI)', bold: true, color: '0B2852', size: 24, font: 'Calibri' })]
                        }),
                        kpiTable,
                        new Paragraph({
                            spacing: { before: 240, after: 100 },
                            children: [new TextRun({ text: '2. Jumlah Alumni per Program Studi', bold: true, color: '0B2852', size: 24, font: 'Calibri' })]
                        }),
                        prodiTable,
                        new Paragraph({
                            spacing: { before: 240, after: 100 },
                            children: [new TextRun({ text: '3. Daftar Data Alumni Terfilter', bold: true, color: '0B2852', size: 24, font: 'Calibri' })]
                        }),
                        alumniTable
                    ]
                }]
            });

            const blob = await Packer.toBlob(doc);
            const fileSlug = periodeMode === 'all' ? 'Semua_Periode' : `${appliedStartYear}_${appliedEndYear}`;
            triggerBlobDownload(blob, `Laporan_Alumni_FT_UNDIP_${fileSlug}.docx`);
        }

        confirmDownloadReportBtn.addEventListener('click', async () => {
            const reportData = getFilteredReportData();
            confirmDownloadReportBtn.disabled = true;
            confirmDownloadReportBtn.textContent = 'Mengunduh...';
            exportStatusText.textContent = `Sedang membuat file ${selectedFormat.toUpperCase()} (${reportData.labelPeriode})...`;

            try {
                if (selectedFormat === 'pdf') {
                    generatePDFReport(reportData);
                } else if (selectedFormat === 'xlsx') {
                    generateExcelReport(reportData);
                } else if (selectedFormat === 'docx') {
                    await generateWordReport(reportData);
                }
                exportStatusText.textContent = `Berhasil mengunduh laporan (${selectedFormat.toUpperCase()})!`;
                setTimeout(() => {
                    closeReportModal();
                }, 700);
            } catch (err) {
                console.error(err);
                exportStatusText.textContent = 'Gagal membuat file. Pastikan koneksi internet aktif untuk memuat library.';
            } finally {
                confirmDownloadReportBtn.disabled = false;
                confirmDownloadReportBtn.textContent = 'Unduh';
            }
        });
    </script>
</body>
</html>