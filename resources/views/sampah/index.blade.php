@extends('layouts.app')

@section('title', 'Sampah')
@section('breadcrumb', 'Sampah')
@section('judul', 'Sampah')
@section('subjudul', 'Data yang dihapus masih dapat dipulihkan. Penghapusan permanent hanya dapat dilakukan Superadmin')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sampah - Fakultas Teknik UNDIP</title>
    <!-- Google Font Alexandria & Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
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
                            stroke: '#E8EDF3',
                            grayText: '#989898',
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

        /* ===== Sidebar (Sesuai style layout.css) ===== */
        aside.sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 40;
            width: 245px;
            min-width: 245px;
            max-width: 245px;
            display: flex;
            flex-direction: column;
            padding: 1.5rem 0.9rem 0.9rem;
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            color: #fff;
            background: linear-gradient(180deg, #082250 0%, #0f3470 55%, #1a4687 100%);
        }
        aside.sidebar::-webkit-scrollbar { display: none; }
        aside.sidebar, aside.sidebar * {
            font-family: "Montserrat", system-ui, sans-serif;
            line-height: normal;
        }
        aside.sidebar .sb-logo { text-align: center; margin-bottom: 1.2rem; }
        aside.sidebar .sb-nav { flex: 1; }
        aside.sidebar .sb-judul {
            margin: 1.1rem 0 0.35rem 0.6rem;
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.85);
        }
        aside.sidebar .sb-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.5rem 0.6rem;
            margin-bottom: 0.1rem;
            border-radius: 10px;
            font-size: 0.78rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.62);
            text-decoration: none;
        }
        aside.sidebar .sb-item svg { width: 1rem !important; height: 1rem !important; flex: 0 0 1rem; fill: currentColor; }
        aside.sidebar .sb-item:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        aside.sidebar .sb-item.aktif { background: #0a2150; color: #f5c93c; }
        aside.sidebar .sb-badge {
            margin-left: auto;
            min-width: 1.15rem;
            height: 1.15rem;
            padding: 0 0.3rem;
            display: grid;
            place-items: center;
            border-radius: 999px;
            background: #fff;
            color: #0b2454;
            font-size: 0.62rem;
            font-weight: 800;
        }
        aside.sidebar .sb-user {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-top: 1rem;
            padding: 0.55rem 0.65rem;
            border-radius: 12px;
            background: #fff;
            color: #0b2454;
        }
        aside.sidebar .sb-user .avatar {
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            overflow: hidden;
            background: #0b2454;
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
        }
        aside.sidebar .sb-user strong {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
        }
        aside.sidebar .sb-user span { font-size: 0.62rem; color: #6b7280; }
        aside.sidebar .sb-foot {
            margin: 0.6rem 0 0;
            text-align: center;
            font-size: 0.55rem;
            letter-spacing: 0.12em;
            color: rgba(255, 255, 255, 0.4);
        }

        /* ===== Main Content & Header dari Codingan Dashboard ===== */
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
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .bell-notif-popover {
            background: #FFFFFF;
            border: 1px solid #F1F5F9;
            box-shadow: 0 12px 32px rgba(11, 40, 82, 0.14);
            border-radius: 18px;
            transition: opacity 0.18s ease, transform 0.18s ease;
        }

        /* ===== UI Halaman Sampah ===== */
        .btn-pulihkan-semua {
            background: #FFFFFF;
            border: 1px solid #EDF2F7;
            outline: none;
            color: #0B2852;
            border-radius: 9999px;
            box-shadow: 0 4px 14px rgba(11, 40, 82, 0.08);
            transition: all 0.2s ease;
        }
        .btn-pulihkan-semua:hover:not(:disabled) {
            background: #F8FAFC;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(11, 40, 82, 0.12);
        }
        .btn-pulihkan-semua:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }
        .btn-kosongkan-sampah {
            background: linear-gradient(180deg, #7E0000 0%, #DF0202 100%);
            border: 0 !important;
            outline: none;
            color: #FFFFFF;
            border-radius: 9999px;
            box-shadow: 0 4px 14px rgba(126, 0, 0, 0.24);
            transition: all 0.2s ease;
        }
        .btn-kosongkan-sampah:hover:not(:disabled) {
            filter: brightness(1.05);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(126, 0, 0, 0.32);
        }
        .btn-kosongkan-disabled {
            background: linear-gradient(180deg, #B87272 0%, #D98585 100%);
            border: 0 !important;
            outline: none;
            color: rgba(255, 255, 255, 0.88);
            border-radius: 9999px;
            box-shadow: none;
            cursor: not-allowed;
        }
        .role-notice-banner {
            background: #FFFBEB;
            border: 1px solid #FDE68A;
            border-radius: 12px;
            color: #475569;
            animation: slideFade 0.2s ease;
        }
        @keyframes slideFade {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .search-navy-box {
            background: linear-gradient(90deg, #0B2852 0%, #16477F 58%);
            border: 0 !important;
            border-radius: 32px;
            box-shadow: 0 10px 26px rgba(11, 40, 82, 0.28), 0 4px 10px rgba(11, 40, 82, 0.16);
        }
        .search-input-gold {
            box-shadow: 0 4px 12px rgba(5, 20, 44, 0.24);
        }
        .search-input-gold:focus,
        .search-input-gold.is-open {
            outline: none;
            box-shadow: 0 0 0 1.5px #DFB848, 0 6px 16px rgba(5, 20, 44, 0.3);
        }
        .custom-dropdown-menu {
            background: #FFFFFF;
            border: 1px solid #E8EDF3;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(11, 40, 82, 0.14), 0 4px 10px rgba(0, 0, 0, 0.05);
            transform-origin: top right;
            animation: dropdownFadeIn 0.16s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .custom-dropdown-menu-up {
            background: #FFFFFF;
            border: 1px solid #E8EDF3;
            border-radius: 16px;
            box-shadow: 0 -10px 26px rgba(11, 40, 82, 0.14), 0 4px 10px rgba(0, 0, 0, 0.05);
            transform-origin: bottom right;
            animation: dropdownFadeUp 0.16s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes dropdownFadeIn {
            from { opacity: 0; transform: translateY(-6px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes dropdownFadeUp {
            from { opacity: 0; transform: translateY(6px) scale(0.97); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .content-box {
            background: #FFFFFF;
            border: 1px solid #E8EDF3;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(11, 40, 82, 0.03);
            overflow: hidden;
        }

        /* ===== Kartu Item Sampah & Tombol Konfirmasi ===== */
        .trash-item-card {
            background: #FFFFFF;
            border: 1px solid #E8EDF3;
            border-radius: 16px;
            box-shadow: 0 1px 4px rgba(11, 40, 82, 0.03);
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        }
        .trash-item-card:hover {
            border-color: #CBD5E1;
            box-shadow: 0 4px 12px rgba(11, 40, 82, 0.06);
        }
        .trash-item-card.is-selected {
            background: #F8FBFF;
            border-color: #93C5FD;
        }

        /* Tombol Pill Pulihkan -> Bulat penuh (9999px), ada garis sebelum diklik, gradasi linear setelah diklik */
        .btn-pill-restore {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            color: #0B2852;
            border-radius: 9999px;
            transition: all 0.18s ease;
        }
        .btn-pill-restore:hover:not(:disabled):not(.is-armed) {
            background: #F8FAFC;
            border-color: #CBD5E1;
        }
        .btn-pill-restore.is-armed:not(:disabled) {
            background: linear-gradient(180deg, #0B2852 0%, #16477F 100%);
            border: 0 !important;
            outline: none !important;
            color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(11, 40, 82, 0.22);
        }
        .btn-pill-restore.is-armed:hover:not(:disabled) {
            filter: brightness(1.06);
            border: 0 !important;
        }
        .btn-pill-restore:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Tombol Ikon Sampah -> Bulat penuh (9999px), ada garis sebelum diklik, tanpa garis setelah diklik */
        .btn-icon-permanent {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            color: #64748B;
            border-radius: 9999px;
            transition: all 0.18s ease;
        }
        .btn-icon-permanent:hover:not(:disabled):not(.is-armed) {
            background: #FFF5F5;
            border-color: #FCA5A5;
            color: #B91C1C;
        }
        .btn-icon-permanent.is-armed:not(:disabled) {
            background: linear-gradient(180deg, #7E0000 0%, #DF0202 100%);
            border: 0 !important;
            outline: none !important;
            color: #FFFFFF;
            padding-left: 0.85rem;
            padding-right: 0.85rem;
            width: auto;
            box-shadow: 0 2px 6px rgba(126, 0, 0, 0.26);
        }
        .btn-icon-permanent.is-armed:hover:not(:disabled) {
            filter: brightness(1.06);
            border: 0 !important;
        }
        .btn-icon-permanent:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .box-selection-footer {
            background: #FAFCFF;
            border: 1px solid #E8EDF3;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(11, 40, 82, 0.04);
            animation: fadeInFooter 0.16s ease;
        }
        @keyframes fadeInFooter {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .btn-bulk-restore {
            background: linear-gradient(180deg, #0B2852 0%, #16477F 100%);
            border: 0 !important;
            color: #FFFFFF;
            border-radius: 9999px;
            box-shadow: 0 2px 4px rgba(11, 40, 82, 0.22);
            transition: all 0.18s ease;
        }
        .btn-bulk-restore:hover {
            filter: brightness(1.06);
        }
        .btn-bulk-permanent {
            background: linear-gradient(180deg, #7E0000 0%, #DF0202 100%);
            border: 0 !important;
            color: #FFFFFF;
            border-radius: 9999px;
            box-shadow: 0 2px 4px rgba(126, 0, 0, 0.24);
            transition: all 0.18s ease;
        }
        .btn-bulk-permanent:hover {
            filter: brightness(1.06);
        }
        .custom-checkbox {
            appearance: none;
            -webkit-appearance: none;
            width: 17px;
            height: 17px;
            border: 1.5px solid #CBD5E1;
            border-radius: 5px;
            background-color: #FFFFFF;
            cursor: pointer;
            position: relative;
            transition: all 0.15s ease;
        }
        .custom-checkbox:checked {
            background-color: #0B2852;
            border-color: #0B2852;
        }
        .custom-checkbox:checked::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 2px;
            width: 5px;
            height: 9px;
            border: solid #FFFFFF;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background: #989898;
            border-radius: 9999px;
        }

        /* Saat menu Tanggal / Jenis terbuka, kotak biru naik di atas baris halaman
           supaya tombol Terapkan & Reset tidak tertutup lapisan transparan */
        .search-navy-box:has(#dateDropdownMenuList:not(.hidden)),
        .search-navy-box:has(#dropdownMenuList:not(.hidden)) { z-index: 35; }

        /* Dropdown "data per halaman": tulisan dikecilkan */
        #perPageTriggerBtn,
        #perPageMenuList .per-page-option { font-size: 10.5px; }

        .app-main { display: none !important; }
        .app { height: 0 !important; min-height: 0 !important; overflow: visible !important; }
        body.app-body { min-height: 0 !important; }
    </style>
</head>
<body class="antialiased">

    @php
        $pengguna = auth()->user();
        $profilUrl = Route::has('profil') ? route('profil') : url('/profil');
    @endphp

    <!-- SIDEBAR NAVIGASI -->
    <aside class="sidebar">
        <div class="sb-logo">
            <div class="w-16 h-16 mx-auto mb-2 rounded-full bg-white/10 border border-white/25 flex items-center justify-center font-extrabold text-sm tracking-wider text-[#FFE18E]">
                UNDIP
            </div>
            <div class="text-[11px] font-bold tracking-widest uppercase text-white/90">Fakultas Teknik</div>
        </div>

        <nav class="sb-nav">
            <div class="sb-judul">Menu Utama</div>
            <a href="dashboard.html" class="sb-item">
                <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="alum.html" class="sb-item">
                <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                <span>Data Alumni</span>
            </a>
            <a href="program studi.html" class="sb-item">
                <svg viewBox="0 0 24 24"><path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82zM12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/></svg>
                <span>Program Studi</span>
            </a>

            <div class="sb-judul">Sistem</div>
            <a href="sampah.html" class="sb-item aktif">
                <svg viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                <span>Sampah</span>
                <span id="sidebarTrashBadge" class="sb-badge">24</span>
            </a>
        </nav>

        <div class="sb-user">
            <div class="avatar">
                @if ($pengguna->foto)
                    <img src="{{ asset('storage/' . $pengguna->foto) }}" alt="Foto {{ $pengguna->name }}" style="width:100%;height:100%;object-fit:cover;">
                @else
                    {{ $pengguna->initials() }}
                @endif
            </div>
            <div>
                <strong>{{ $pengguna->name }}</strong>
                <span>{{ $pengguna->roleLabel() }}</span>
            </div>
        </div>
        <div class="sb-foot">FT UNDIP · 2026</div>
    </aside>

    <!-- MAIN CONTENT WORKSPACE -->
    <main class="main-content px-9 py-6">
        <div class="ambient-glow"></div>

        <!-- HEADER SECTION -->
        <div class="relative z-30 flex items-end justify-between gap-4 mb-5">            <div>
                <div class="text-[11.5px] font-normal text-[#989898] mb-1.5">
                    Fakultas Teknik &nbsp;&gt;&nbsp; <span class="text-[#DFB848] font-semibold">Sampah</span>
                </div>
                <h1 class="dashboard-main-title" data-text="Sampah">Sampah</h1>
                <p class="text-[12.5px] text-[#989898] mt-1 font-normal">
                    Data yang dihapus masih dapat dipulihkan. Penghapusan permanent hanya dapat dilakukan Superadmin
                </p>
            </div>

            <div class="flex flex-col items-end justify-between gap-4 relative">
                <!-- Baris 1: Lonceng Notifikasi & Avatar User -->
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
                        <div id="bellNotifTrashCount" class="text-[11.5px] text-[#8E96A4] mt-1 font-normal">
                            24 data berada di dalam Sampah
                        </div>
                    </div>

                    <a href="{{ $profilUrl }}" title="Profil Akun" aria-label="Profil Akun" class="w-9 h-9 rounded-full overflow-hidden bg-gradient-to-b from-[#09244B] to-[#16457C] text-white font-semibold text-xs shadow-sm flex items-center justify-center hover:opacity-90 transition cursor-pointer">
                        @if ($pengguna->foto)
                            <img src="{{ asset('storage/' . $pengguna->foto) }}" alt="Foto {{ $pengguna->name }}" class="w-full h-full object-cover">
                        @else
                            {{ $pengguna->initials() }}
                        @endif
                    </a>
                </div>

                <!-- Baris 2: Tombol Pulihkan Semua & Kosongkan Sampah -->
                <div class="flex items-center gap-3">
                    <button id="restoreAllBtn" type="button" class="btn-pulihkan-semua px-4 py-2 text-[11.5px] font-semibold flex items-center gap-2 cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-[#DFB848] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 14L4 9l5-5"/>
                            <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/>
                        </svg>
                        <span>Pulihkan Semua</span>
                    </button>

                    <button id="emptyTrashBtn" type="button" class="btn-kosongkan-sampah px-4 py-2 text-[11.5px] font-semibold flex items-center gap-2 cursor-pointer">
                        <svg id="emptyTrashIcon" class="w-3.5 h-3.5 text-[#FFE18E] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M9.2 3.5H14.8L16.3 5.5H20.5V8H3.5V5.5H7.7L9.2 3.5ZM5.5 9.5H18.5V19C18.5 20.38 17.38 21.5 16 21.5H8C6.62 21.5 5.5 20.38 5.5 19V9.5ZM8.8 12.2V18.5H10.7V12.2H8.8ZM13.3 12.2V18.5H15.2V12.2H13.3Z"/>
                        </svg>
                        <span>Kosongkan Sampah</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- BANNER PEMBERITAHUAN KHUSUS NON-SUPERADMIN -->
        <div id="adminUnivNoticeBanner" class="hidden relative z-10 role-notice-banner px-4 py-3 mb-5 flex items-center gap-3 text-[11.5px]">
            <svg class="w-4 h-4 text-[#0B2852] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span>
                Anda masuk sebagai <strong class="font-semibold text-[#0B2852]">Admin Universitas</strong>. Penghapusan permanen hanya dapat dilakukan oleh Super Admin, namun Anda tetap dapat memulihkan data dari Sampah.
            </span>
        </div>

        <!-- KOTAK BIRU SEARCH & FILTER -->
        <section class="relative z-20 search-navy-box p-4 mb-5">
            <div class="flex flex-wrap items-center gap-3.5">
                <!-- Input Cari -->
                <div class="relative flex-1 min-w-[240px]">
                    <svg class="w-4 h-4 text-[#989898] absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                    </svg>
                    <input id="searchTrashInput" type="text" placeholder="Cari nama, NIM, atau prodi data yang dihapus..." class="search-input-gold w-full pl-11 pr-5 py-2.5 text-[12px] text-[#0B2852] placeholder-[#989898] bg-white border-0 rounded-full transition">
                </div>

                <!-- DROPDOWN FILTER TANGGAL -->
                <div id="customDateDropdown" class="relative w-[196px] select-none">
                    <button id="dateDropdownTriggerBtn" type="button" aria-haspopup="listbox" aria-expanded="false" class="search-input-gold w-full bg-white rounded-full px-4 py-2.5 text-[12px] font-medium text-[#0B2852] flex items-center justify-between gap-2 transition hover:bg-slate-50 cursor-pointer">
                        <span class="flex items-center gap-2 truncate">
                            <svg class="w-4 h-4 text-[#0B2852] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/>
                                <line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            <span id="dateDropdownSelectedLabel" class="truncate">Tanggal Terbaru</span>
                        </span>
                        <svg id="dateDropdownChevron" class="w-4 h-4 text-[#0B2852] transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Menu Popover Filter Tanggal -->
                    <div id="dateDropdownMenuList" role="listbox" class="custom-dropdown-menu hidden absolute right-0 top-[calc(100%+8px)] w-[235px] p-1.5 z-40">
                        <button type="button" data-date-mode="newest" class="date-dropdown-option w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[11.5px] font-semibold text-[#0B2852] bg-[#EDF4FC] transition cursor-pointer">
                            <span>Tanggal Terbaru</span>
                            <svg class="date-check-icon w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                        <button type="button" data-date-mode="oldest" class="date-dropdown-option w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                            <span>Tanggal Terlama</span>
                            <svg class="date-check-icon hidden w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>

                        <div class="my-1.5 border-t border-[#E8EDF3]"></div>

                        <!-- Opsi Filter Tanggal Spesifik -->
                        <button type="button" id="openCustomDatePickerBtn" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 transition cursor-pointer">
                            <span class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-[#0B2852]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                <span>Filter Tanggal</span>
                            </span>
                            <svg id="customDateCheckIcon" class="hidden w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>

                        <!-- Sub-panel Pilih Tanggal Spesifik -->
                        <div id="customDateInputPanel" class="hidden mt-1.5 p-2.5 bg-[#F8FAFC] rounded-xl border border-[#E8EDF3] space-y-2">
                            <label class="block text-[10px] font-semibold text-[#64748B]">Pilih tanggal dihapus:</label>
                            <input id="specificDateInput" type="date" class="w-full px-2.5 py-1.5 text-[11px] text-[#0B2852] bg-white border border-[#CBD5E1] rounded-lg focus:outline-none focus:border-[#0B2852]">
                            <div class="flex items-center justify-between gap-2 pt-1">
                                <button type="button" id="resetSpecificDateBtn" class="text-[10.5px] font-medium text-[#64748B] hover:text-[#0B2852] cursor-pointer">Reset</button>
                                <button type="button" id="applySpecificDateBtn" class="px-3 py-1 rounded-full bg-[#0B2852] text-white text-[10.5px] font-semibold hover:bg-[#17477F] transition cursor-pointer">Terapkan</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CUSTOM DROPDOWN JENIS DATA -->
                <div id="customTypeDropdown" class="relative w-[176px] select-none">
                    <button id="dropdownTriggerBtn" type="button" aria-haspopup="listbox" aria-expanded="false" class="search-input-gold w-full bg-white rounded-full px-4 py-2.5 text-[12px] font-medium text-[#0B2852] flex items-center justify-between gap-2 transition hover:bg-slate-50 cursor-pointer">
                        <span id="dropdownSelectedLabel">Semua Jenis</span>
                        <svg id="dropdownChevron" class="w-4 h-4 text-[#0B2852] transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Menu Popover -->
                    <div id="dropdownMenuList" role="listbox" class="custom-dropdown-menu hidden absolute right-0 top-[calc(100%+8px)] w-full p-1.5 z-40">
                        <button type="button" data-value="Semua" class="dropdown-option w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[11.5px] font-semibold text-[#0B2852] bg-[#EDF4FC] transition cursor-pointer">
                            <span>Semua Jenis</span>
                            <svg class="check-icon w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                        <button type="button" data-value="Alumni" class="dropdown-option w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                            <span>Alumni</span>
                            <svg class="check-icon hidden w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                        <button type="button" data-value="Program Studi" class="dropdown-option w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                            <span>Program Studi</span>
                            <svg class="check-icon hidden w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- DAFTAR KARTU DATA TERHAPUS -->
        <section id="trashListContainer" class="relative z-10 space-y-3 mb-5"></section>

        <!-- PAGINATION BAR -->
        <section id="paginationBar" class="relative z-20 flex flex-wrap items-center justify-between gap-4 px-1 mb-8 select-none">
            <div id="paginationInfoText" class="text-[11.5px] font-normal text-[#989898]">
                Menampilkan 1–5 dari 24 data
            </div>

            <div id="paginationControls" class="flex items-center gap-1.5"></div>

            <!-- Kanan Paling Bawah: Pilihan Jumlah Data per Halaman -->
            <div id="perPageDropdownWrapper" class="relative select-none">
                <button id="perPageTriggerBtn" type="button" aria-haspopup="listbox" aria-expanded="false" class="bg-white border border-[#E8EDF3] hover:border-[#CBD5E1] rounded-full px-4 py-2 text-[11.5px] font-semibold text-[#0B2852] shadow-xs flex items-center gap-2.5 transition cursor-pointer">
                    <span id="perPageSelectedLabel">5 data per halaman</span>
                    <svg id="perPageChevron" class="w-3.5 h-3.5 text-[#0B2852] transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div id="perPageMenuList" role="listbox" class="custom-dropdown-menu-up hidden absolute right-0 bottom-[calc(100%+8px)] w-[188px] p-1.5 z-40">
                    <button type="button" data-per-page="5" class="per-page-option w-full flex items-center justify-between px-3.5 py-2 rounded-xl text-[11.5px] font-semibold text-[#0B2852] bg-[#EDF4FC] transition cursor-pointer">
                        <span>5 data per halaman</span>
                        <svg class="per-page-check w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                    <button type="button" data-per-page="10" class="per-page-option w-full flex items-center justify-between px-3.5 py-2 rounded-xl text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                        <span>10 data per halaman</span>
                        <svg class="per-page-check hidden w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                    <button type="button" data-per-page="15" class="per-page-option w-full flex items-center justify-between px-3.5 py-2 rounded-xl text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                        <span>15 data per halaman</span>
                        <svg class="per-page-check hidden w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                    <button type="button" data-per-page="20" class="per-page-option w-full flex items-center justify-between px-3.5 py-2 rounded-xl text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                        <span>20 data per halaman</span>
                        <svg class="per-page-check hidden w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                    <button type="button" data-per-page="25" class="per-page-option w-full flex items-center justify-between px-3.5 py-2 rounded-xl text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                        <span>25 data per halaman</span>
                        <svg class="per-page-check hidden w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </section>

        <!-- EMPTY STATE (SAMPAH KOSONG) -->
        <section id="emptyTrashState" class="hidden relative z-10 content-box min-h-[290px] flex flex-col items-center justify-center text-center p-10">
            <div class="w-16 h-16 rounded-full bg-[#F4F7FB] flex items-center justify-center text-[#0B2852] mb-4">
                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M9.2 3.5H14.8L16.3 5.5H20.5V8H3.5V5.5H7.7L9.2 3.5ZM5.5 9.5H18.5V19C18.5 20.38 17.38 21.5 16 21.5H8C6.62 21.5 5.5 20.38 5.5 19V9.5ZM8.8 12.2V18.5H10.7V12.2H8.8ZM13.3 12.2V18.5H15.2V12.2H13.3Z"/>
                </svg>
            </div>
            <h2 class="text-[14.5px] font-semibold text-[#000000]">Sampah kosong</h2>
            <p class="text-[11.5px] font-normal text-[#989898] mt-1.5 leading-relaxed max-w-[330px]">
                Data yang Anda hapus akan muncul di sini dan dapat dipulihkan kapan saja.
            </p>
        </section>

        <!-- EMPTY STATE (DATA TIDAK DITEMUKAN SAAT PENCARIAN / FILTER) -->
        <section id="noResultTrashState" class="hidden relative z-10 content-box min-h-[290px] flex flex-col items-center justify-center text-center p-10">
            <div class="w-16 h-16 rounded-full bg-[#F4F7FB] flex items-center justify-center text-[#0B2852] mb-4">
                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    <circle cx="11" cy="11" r="2.2" fill="currentColor" stroke="none"></circle>
                </svg>
            </div>
            <h2 class="text-[14.5px] font-semibold text-[#000000]">Data tidak ditemukan</h2>
            <p class="text-[11.5px] font-normal text-[#989898] mt-1.5 leading-relaxed max-w-[330px]">
                Coba ubah kata kunci atau hapus beberapa filter yang aktif.
            </p>
            <button id="resetSearchBtn" type="button" class="mt-5 bg-white border border-[#E8EDF3] hover:border-[#CBD5E1] rounded-full px-4 py-2 text-[11.5px] font-semibold text-[#0B2852] transition cursor-pointer">
                Reset pencarian
            </button>
        </section>
    </main>

    <script>
        // Peran dari akun yang sedang login
        let isSuperAdmin = @json((bool) optional(auth()->user())->isSuperAdmin());

        // Alamat dan token untuk menghubungi server (backend Sampah)
        const CSRF_TOKEN = @json(csrf_token());
        const SAMPAH_URL = {
            pulihkan:      @json(route('sampah.pulihkan')),
            pulihkanSemua: @json(route('sampah.pulihkan-semua')),
            hapus:         @json(route('sampah.hapus')),
            kosongkan:     @json(route('sampah.kosongkan')),
        };

        // Kirim perubahan ke server. Kalau gagal, muat ulang supaya tampilan sama dengan database.
        async function kirimKeServer(metode, url, keys) {
            try {
                const res = await fetch(url, {
                    method: metode,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({ keys: keys }),
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);

                // Ada data yang tidak bisa dipulihkan (mis. nama/kode program studi sudah dipakai)
                let hasil = {};
                try { hasil = await res.json(); } catch (e) {}
                if (Array.isArray(hasil.gagal) && hasil.gagal.length > 0) {
                    alert(hasil.gagal.join('\n\n'));
                    location.reload();
                }
            } catch (err) {
                alert('Perubahan gagal disimpan ke server. Halaman akan dimuat ulang.');
                location.reload();
            }
        }
        let itemsPerPage = 5;
        let currentPage = 1;

        // Data diambil dari database (tabel sampah) lewat SampahController@index
        let trashItems = @json($items).map(item => ({ ...item, checked: false, armedAction: null }));

        let selectedType = 'Semua';
        let dateSortMode = 'newest';
        let specificDateFilter = '';

        const bellNotifBtn = document.getElementById('bellNotifBtn');
        const bellNotifPopover = document.getElementById('bellNotifPopover');
        const bellNotifTrashCount = document.getElementById('bellNotifTrashCount');
        const sidebarTrashBadge = document.getElementById('sidebarTrashBadge');

        bellNotifBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            bellNotifPopover.classList.toggle('hidden');
        });
        bellNotifPopover.addEventListener('click', (e) => e.stopPropagation());

        const trashListContainer = document.getElementById('trashListContainer');
        const paginationBar = document.getElementById('paginationBar');
        const paginationInfoText = document.getElementById('paginationInfoText');
        const paginationControls = document.getElementById('paginationControls');
        const emptyTrashState = document.getElementById('emptyTrashState');
        const noResultTrashState = document.getElementById('noResultTrashState');
        const resetSearchBtn = document.getElementById('resetSearchBtn');
        const searchTrashInput = document.getElementById('searchTrashInput');
        const restoreAllBtn = document.getElementById('restoreAllBtn');
        const emptyTrashBtn = document.getElementById('emptyTrashBtn');
        const emptyTrashIcon = document.getElementById('emptyTrashIcon');
        const adminUnivNoticeBanner = document.getElementById('adminUnivNoticeBanner');

        const customDateDropdown = document.getElementById('customDateDropdown');
        const dateDropdownTriggerBtn = document.getElementById('dateDropdownTriggerBtn');
        const dateDropdownSelectedLabel = document.getElementById('dateDropdownSelectedLabel');
        const dateDropdownChevron = document.getElementById('dateDropdownChevron');
        const dateDropdownMenuList = document.getElementById('dateDropdownMenuList');
        const dateDropdownOptions = document.querySelectorAll('.date-dropdown-option');
        const openCustomDatePickerBtn = document.getElementById('openCustomDatePickerBtn');
        const customDateCheckIcon = document.getElementById('customDateCheckIcon');
        const customDateInputPanel = document.getElementById('customDateInputPanel');
        const specificDateInput = document.getElementById('specificDateInput');
        const applySpecificDateBtn = document.getElementById('applySpecificDateBtn');
        const resetSpecificDateBtn = document.getElementById('resetSpecificDateBtn');

        const customTypeDropdown = document.getElementById('customTypeDropdown');
        const dropdownTriggerBtn = document.getElementById('dropdownTriggerBtn');
        const dropdownSelectedLabel = document.getElementById('dropdownSelectedLabel');
        const dropdownChevron = document.getElementById('dropdownChevron');
        const dropdownMenuList = document.getElementById('dropdownMenuList');
        const dropdownOptions = document.querySelectorAll('.dropdown-option');

        const perPageDropdownWrapper = document.getElementById('perPageDropdownWrapper');
        const perPageTriggerBtn = document.getElementById('perPageTriggerBtn');
        const perPageSelectedLabel = document.getElementById('perPageSelectedLabel');
        const perPageChevron = document.getElementById('perPageChevron');
        const perPageMenuList = document.getElementById('perPageMenuList');
        const perPageOptions = document.querySelectorAll('.per-page-option');

        function getCustomTrashSvg(className) {
            return `<svg class="${className}" viewBox="0 0 24 24" fill="currentColor">
                <path d="M9.2 3.5H14.8L16.3 5.5H20.5V8H3.5V5.5H7.7L9.2 3.5ZM5.5 9.5H18.5V19C18.5 20.38 17.38 21.5 16 21.5H8C6.62 21.5 5.5 20.38 5.5 19V9.5ZM8.8 12.2V18.5H10.7V12.2H8.8ZM13.3 12.2V18.5H15.2V12.2H13.3Z"/>
            </svg>`;
        }

        function toggleTypeDropdown(forceState) {
            const isOpen = forceState !== undefined ? forceState : dropdownMenuList.classList.contains('hidden');
            if (isOpen) {
                toggleDateDropdown(false);
                togglePerPageDropdown(false);
                dropdownMenuList.classList.remove('hidden');
                dropdownChevron.classList.add('rotate-180');
                dropdownTriggerBtn.classList.add('is-open');
                dropdownTriggerBtn.setAttribute('aria-expanded', 'true');
            } else {
                dropdownMenuList.classList.add('hidden');
                dropdownChevron.classList.remove('rotate-180');
                dropdownTriggerBtn.classList.remove('is-open');
                dropdownTriggerBtn.setAttribute('aria-expanded', 'false');
            }
        }

        function toggleDateDropdown(forceState) {
            const isOpen = forceState !== undefined ? forceState : dateDropdownMenuList.classList.contains('hidden');
            if (isOpen) {
                toggleTypeDropdown(false);
                togglePerPageDropdown(false);
                dateDropdownMenuList.classList.remove('hidden');
                dateDropdownChevron.classList.add('rotate-180');
                dateDropdownTriggerBtn.classList.add('is-open');
                dateDropdownTriggerBtn.setAttribute('aria-expanded', 'true');
            } else {
                dateDropdownMenuList.classList.add('hidden');
                dateDropdownChevron.classList.remove('rotate-180');
                dateDropdownTriggerBtn.classList.remove('is-open');
                dateDropdownTriggerBtn.setAttribute('aria-expanded', 'false');
            }
        }

        function togglePerPageDropdown(forceState) {
            const isOpen = forceState !== undefined ? forceState : perPageMenuList.classList.contains('hidden');
            if (isOpen) {
                toggleTypeDropdown(false);
                toggleDateDropdown(false);
                perPageMenuList.classList.remove('hidden');
                perPageChevron.classList.add('rotate-180');
                perPageTriggerBtn.classList.add('border-[#0B2852]');
                perPageTriggerBtn.setAttribute('aria-expanded', 'true');
            } else {
                perPageMenuList.classList.add('hidden');
                perPageChevron.classList.remove('rotate-180');
                perPageTriggerBtn.classList.remove('border-[#0B2852]');
                perPageTriggerBtn.setAttribute('aria-expanded', 'false');
            }
        }

        dropdownTriggerBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleTypeDropdown();
        });

        dateDropdownTriggerBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleDateDropdown();
        });

        perPageTriggerBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            togglePerPageDropdown();
        });

        perPageOptions.forEach(option => {
            option.addEventListener('click', () => {
                itemsPerPage = parseInt(option.getAttribute('data-per-page'), 10);
                perPageSelectedLabel.textContent = option.querySelector('span').textContent;

                perPageOptions.forEach(opt => {
                    const isSelected = opt === option;
                    const checkIcon = opt.querySelector('.per-page-check');
                    if (isSelected) {
                        opt.classList.add('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                        opt.classList.remove('font-medium', 'hover:bg-slate-100');
                        checkIcon.classList.remove('hidden');
                    } else {
                        opt.classList.remove('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                        opt.classList.add('font-medium', 'hover:bg-slate-100');
                        checkIcon.classList.add('hidden');
                    }
                });

                currentPage = 1;
                togglePerPageDropdown(false);
                renderTrashList();
            });
        });

        dateDropdownOptions.forEach(option => {
            option.addEventListener('click', () => {
                dateSortMode = option.getAttribute('data-date-mode');
                specificDateFilter = '';
                specificDateInput.value = '';
                dateDropdownSelectedLabel.textContent = option.querySelector('span').textContent;

                dateDropdownOptions.forEach(opt => {
                    const isSelected = opt === option;
                    const checkIcon = opt.querySelector('.date-check-icon');
                    if (isSelected) {
                        opt.classList.add('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                        opt.classList.remove('font-medium', 'hover:bg-slate-100');
                        checkIcon.classList.remove('hidden');
                    } else {
                        opt.classList.remove('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                        opt.classList.add('font-medium', 'hover:bg-slate-100');
                        checkIcon.classList.add('hidden');
                    }
                });

                openCustomDatePickerBtn.classList.remove('bg-[#EDF4FC]', 'font-semibold');
                openCustomDatePickerBtn.classList.add('font-medium', 'hover:bg-slate-100');
                customDateCheckIcon.classList.add('hidden');
                customDateInputPanel.classList.add('hidden');

                currentPage = 1;
                toggleDateDropdown(false);
                renderTrashList();
            });
        });

        openCustomDatePickerBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            customDateInputPanel.classList.toggle('hidden');
        });

        function formatIndoDateShort(isoStr) {
            if (!isoStr) return 'Filter Tanggal';
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const parts = isoStr.split('-');
            if (parts.length !== 3) return isoStr;
            const day = parseInt(parts[2], 10);
            const month = months[parseInt(parts[1], 10) - 1] || '';
            const year = parts[0];
            return `${day} ${month} ${year}`;
        }

        applySpecificDateBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (!specificDateInput.value) return;
            dateSortMode = 'specific';
            specificDateFilter = specificDateInput.value;
            dateDropdownSelectedLabel.textContent = formatIndoDateShort(specificDateFilter);

            dateDropdownOptions.forEach(opt => {
                opt.classList.remove('bg-[#EDF4FC]', 'font-semibold');
                opt.classList.add('font-medium', 'hover:bg-slate-100');
                opt.querySelector('.date-check-icon').classList.add('hidden');
            });

            openCustomDatePickerBtn.classList.add('bg-[#EDF4FC]', 'font-semibold');
            openCustomDatePickerBtn.classList.remove('font-medium', 'hover:bg-slate-100');
            customDateCheckIcon.classList.remove('hidden');

            currentPage = 1;
            toggleDateDropdown(false);
            renderTrashList();
        });

        resetSpecificDateBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            specificDateInput.value = '';
            specificDateFilter = '';
            dateSortMode = 'newest';
            dateDropdownSelectedLabel.textContent = 'Tanggal Terbaru';

            dateDropdownOptions.forEach(opt => {
                const isNewest = opt.getAttribute('data-date-mode') === 'newest';
                opt.classList.toggle('bg-[#EDF4FC]', isNewest);
                opt.classList.toggle('font-semibold', isNewest);
                opt.classList.toggle('font-medium', !isNewest);
                opt.querySelector('.date-check-icon').classList.toggle('hidden', !isNewest);
            });

            openCustomDatePickerBtn.classList.remove('bg-[#EDF4FC]', 'font-semibold');
            openCustomDatePickerBtn.classList.add('font-medium', 'hover:bg-slate-100');
            customDateCheckIcon.classList.add('hidden');
            customDateInputPanel.classList.add('hidden');

            currentPage = 1;
            toggleDateDropdown(false);
            renderTrashList();
        });

        dropdownOptions.forEach(option => {
            option.addEventListener('click', () => {
                selectedType = option.getAttribute('data-value');
                dropdownSelectedLabel.textContent = option.querySelector('span').textContent;

                dropdownOptions.forEach(opt => {
                    const isSelected = opt === option;
                    const checkIcon = opt.querySelector('.check-icon');
                    if (isSelected) {
                        opt.classList.add('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                        opt.classList.remove('font-medium', 'hover:bg-slate-100');
                        checkIcon.classList.remove('hidden');
                    } else {
                        opt.classList.remove('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                        opt.classList.add('font-medium', 'hover:bg-slate-100');
                        checkIcon.classList.add('hidden');
                    }
                });

                currentPage = 1;
                toggleTypeDropdown(false);
                renderTrashList();
            });
        });

        document.addEventListener('click', (e) => {
            if (!bellNotifPopover.classList.contains('hidden')) {
                bellNotifPopover.classList.add('hidden');
            }
            if (!customTypeDropdown.contains(e.target)) {
                toggleTypeDropdown(false);
            }
            if (!customDateDropdown.contains(e.target)) {
                toggleDateDropdown(false);
            }
            if (!perPageDropdownWrapper.contains(e.target)) {
                togglePerPageDropdown(false);
            }
            if (!e.target.closest('.action-two-step-btn')) {
                let hasArmed = false;
                trashItems.forEach(item => {
                    if (item.armedAction !== null) {
                        item.armedAction = null;
                        hasArmed = true;
                    }
                });
                if (hasArmed) renderTrashList();
            }
        });

        function applyRoleUI() {
            if (isSuperAdmin) {
                adminUnivNoticeBanner.classList.add('hidden');
                emptyTrashBtn.disabled = false;
                emptyTrashBtn.className = 'btn-kosongkan-sampah px-4 py-2 text-[11.5px] font-semibold flex items-center gap-2 cursor-pointer';
                emptyTrashIcon.setAttribute('class', 'w-3.5 h-3.5 text-[#FFE18E] shrink-0');
            } else {
                adminUnivNoticeBanner.classList.remove('hidden');
                emptyTrashBtn.disabled = true;
                emptyTrashBtn.className = 'btn-kosongkan-disabled px-4 py-2 text-[11.5px] font-semibold flex items-center gap-2';
                emptyTrashIcon.setAttribute('class', 'w-3.5 h-3.5 text-[#FFE18E]/75 shrink-0');
            }
            renderTrashList();
        }

        function getFilteredAndSortedItems() {
            const keyword = searchTrashInput.value.trim().toLowerCase();
            let result = trashItems.filter(item => {
                const matchKeyword =
                    item.name.toLowerCase().includes(keyword) ||
                    item.nim.toLowerCase().includes(keyword) ||
                    item.prodi.toLowerCase().includes(keyword) ||
                    item.reason.toLowerCase().includes(keyword) ||
                    item.deletedBy.toLowerCase().includes(keyword);
                const matchType = selectedType === 'Semua' || item.category === selectedType;
                const matchDate = dateSortMode !== 'specific' || !specificDateFilter || item.dateISO === specificDateFilter;
                return matchKeyword && matchType && matchDate;
            });

            result.sort((a, b) => {
                if (dateSortMode === 'oldest') {
                    return a.timestamp - b.timestamp;
                }
                return b.timestamp - a.timestamp;
            });

            return result;
        }

        function goToPage(page) {
            currentPage = page;
            trashItems.forEach(item => item.armedAction = null);
            renderTrashList();
        }

        function renderPagination(totalItems, totalPages, startIndex, endIndex) {
            if (totalItems === 0) {
                paginationBar.classList.add('hidden');
                return;
            }

            paginationBar.classList.remove('hidden');
            paginationInfoText.textContent = `Menampilkan ${startIndex + 1}–${endIndex} dari ${totalItems} data`;

            let buttonsHtml = `
                <button type="button" ${currentPage === 1 ? 'disabled' : `onclick="goToPage(${currentPage - 1})"`} class="w-8 h-8 rounded-full border border-[#E8EDF3] bg-white text-[#0B2852] flex items-center justify-center text-xs transition ${currentPage === 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-50 cursor-pointer'}" aria-label="Halaman sebelumnya">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
            `;

            for (let p = 1; p <= totalPages; p++) {
                if (p === currentPage) {
                    buttonsHtml += `
                        <button type="button" onclick="goToPage(${p})" class="w-8 h-8 rounded-full bg-[#0B2852] text-white text-[11.5px] font-bold shadow-xs flex items-center justify-center cursor-pointer">
                            ${p}
                        </button>
                    `;
                } else {
                    buttonsHtml += `
                        <button type="button" onclick="goToPage(${p})" class="w-8 h-8 rounded-full text-[#0B2852] hover:bg-[#F1F5F9] text-[11.5px] font-medium flex items-center justify-center transition cursor-pointer">
                            ${p}
                        </button>
                    `;
                }
            }

            buttonsHtml += `
                <button type="button" ${currentPage === totalPages ? 'disabled' : `onclick="goToPage(${currentPage + 1})"`} class="w-8 h-8 rounded-full border border-[#E8EDF3] bg-white text-[#0B2852] flex items-center justify-center text-xs transition ${currentPage === totalPages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-50 cursor-pointer'}" aria-label="Halaman berikutnya">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            `;

            paginationControls.innerHTML = buttonsHtml;
        }

        function renderTrashList() {
            const filtered = getFilteredAndSortedItems();
            const anyChecked = trashItems.some(item => item.checked);

            bellNotifTrashCount.textContent = `${trashItems.length} data berada di dalam Sampah`;
            if (sidebarTrashBadge) sidebarTrashBadge.textContent = trashItems.length;
            restoreAllBtn.disabled = trashItems.length === 0;
            if (isSuperAdmin) {
                emptyTrashBtn.disabled = trashItems.length === 0;
            }

            if (filtered.length === 0) {
                trashListContainer.innerHTML = '';
                trashListContainer.classList.add('hidden');
                paginationBar.classList.add('hidden');
                // Sampah memang kosong -> "Sampah kosong".
                // Sampah ada isinya tapi tidak cocok dengan pencarian/filter -> "Data tidak ditemukan".
                const sampahMemangKosong = trashItems.length === 0;
                emptyTrashState.classList.toggle('hidden', !sampahMemangKosong);
                noResultTrashState.classList.toggle('hidden', sampahMemangKosong);
                return;
            }

            const totalItems = filtered.length;
            const totalPages = Math.max(1, Math.ceil(totalItems / itemsPerPage));
            if (currentPage > totalPages) currentPage = totalPages;

            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = Math.min(startIndex + itemsPerPage, totalItems);
            const paginatedItems = filtered.slice(startIndex, endIndex);

            emptyTrashState.classList.add('hidden');
            noResultTrashState.classList.add('hidden');
            trashListContainer.classList.remove('hidden');

            const rowsHtml = paginatedItems.map(item => {
                const isRestoreArmed = !anyChecked && item.armedAction === 'restore';
                const isPermanentArmed = !anyChecked && item.armedAction === 'permanent';
                const disabledAttr = anyChecked ? 'disabled' : '';
                const isUrgentExpiry = item.daysLeft <= 7;

                const restoreIconColor = anyChecked ? 'text-[#989898]' : (isRestoreArmed ? 'text-[#FFE18E]' : 'text-[#0B2852]');

                const permanentBtnHtml = isSuperAdmin ? `
                    <button type="button" ${disabledAttr} onclick="handleTwoStepAction(event, ${item.id}, 'permanent')" title="Hapus permanen" aria-label="Hapus permanen ${item.name}" class="action-two-step-btn btn-icon-permanent ${isPermanentArmed ? 'is-armed' : ''} h-8 ${isPermanentArmed ? 'px-3.5 text-[11px] font-semibold' : 'w-8'} flex items-center justify-center gap-1.5 ${anyChecked ? '' : 'cursor-pointer'}">
                        ${isPermanentArmed
                            ? `${getCustomTrashSvg('w-3.5 h-3.5 text-[#FFE18E] shrink-0')}<span>Konfirmasi</span>`
                            : getCustomTrashSvg('w-3.5 h-3.5 shrink-0')
                        }
                    </button>
                ` : '';

                const angkatanBadgeHtml = item.angkatan && item.angkatan !== '-' ? `
                    <span class="bg-[#F1F5F9] text-[#334155] text-[10.5px] font-medium px-2.5 py-0.5 rounded-full">
                        Angkatan ${item.angkatan}
                    </span>
                ` : '';

                const lulusBadgeHtml = item.tahunLulus && item.tahunLulus !== '-' ? `
                    <span class="bg-[#F1F5F9] text-[#334155] text-[10.5px] font-medium px-2.5 py-0.5 rounded-full">
                        Lulus ${item.tahunLulus}
                    </span>
                ` : '';

                const categoryBadgeHtml = item.category === 'Program Studi' ? `
                    <span class="bg-[#EBF2FF] text-[#17477F] text-[10.5px] font-semibold px-2.5 py-0.5 rounded-full">
                        Program Studi
                    </span>
                ` : '';

                return `
                <article class="trash-item-card ${item.checked ? 'is-selected' : ''} p-4">
                    <div class="flex items-start gap-3.5">
                        <!-- Checkbox -->
                        <div class="pt-1.5">
                            <input type="checkbox" ${item.checked ? 'checked' : ''} onchange="toggleCheck(${item.id})" class="custom-checkbox" aria-label="Pilih ${item.name}">
                        </div>

                        <!-- Avatar Inisial -->
                        <div class="w-10 h-10 rounded-full bg-[#EEF2F7] text-[#0B2852] font-bold text-[12px] flex items-center justify-center shrink-0 mt-0.5">
                            ${item.initials}
                        </div>

                        <!-- Detail Utama & Aksi -->
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <div class="text-[13.5px] font-bold text-[#0B2852] leading-snug">${item.name}</div>
                                    <div class="text-[11px] font-medium text-[#64748B] mt-0.5">${item.nim}</div>
                                </div>

                                <!-- Tombol Pulihkan & Ikon Hapus Permanen -->
                                <div class="flex items-center gap-2 shrink-0">
                                    <button type="button" ${disabledAttr} onclick="handleTwoStepAction(event, ${item.id}, 'restore')" class="action-two-step-btn btn-pill-restore ${isRestoreArmed ? 'is-armed' : ''} px-3.5 py-1.5 text-[11px] font-semibold flex items-center gap-1.5 ${anyChecked ? '' : 'cursor-pointer'}">
                                        <svg class="w-3.5 h-3.5 ${restoreIconColor} shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M9 14L4 9l5-5"/>
                                            <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/>
                                        </svg>
                                        <span>${isRestoreArmed ? 'Konfirmasi' : 'Pulihkan'}</span>
                                    </button>
                                    ${permanentBtnHtml}
                                </div>
                            </div>

                            <!-- Baris Badge: Prodi, Angkatan, Lulus -->
                            <div class="flex flex-wrap items-center gap-1.5 mt-2.5">
                                <span class="bg-[#F1F5F9] text-[#334155] text-[10.5px] font-medium px-2.5 py-0.5 rounded-full">
                                    ${item.prodi}
                                </span>
                                ${angkatanBadgeHtml}
                                ${lulusBadgeHtml}
                                ${categoryBadgeHtml}
                            </div>

                            <!-- Baris Metadata: Dihapus tanggal, oleh siapa, dan badge sisa hari -->
                            <div class="flex flex-wrap items-center justify-between gap-2 mt-3 text-[11px] text-[#7A869A]">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-[#94A3B8] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                            <line x1="16" y1="2" x2="16" y2="6"/>
                                            <line x1="8" y1="2" x2="8" y2="6"/>
                                            <line x1="3" y1="10" x2="21" y2="10"/>
                                        </svg>
                                        <span>Dihapus ${item.deletedAt}</span>
                                    </span>
                                    <span class="text-[#CBD5E1]">•</span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-[#94A3B8] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                            <circle cx="12" cy="7" r="4"/>
                                        </svg>
                                        <span>${item.deletedBy}</span>
                                    </span>
                                </div>

                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10.5px] font-medium ${isUrgentExpiry ? 'bg-[#FFFBEB] text-[#9A7418] border border-[#FDE68A]' : 'bg-[#F8FAFC] text-[#64748B] border border-[#E8EDF3]'}">
                                    <svg class="w-3 h-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                    <span>${item.daysLeft} hari lagi</span>
                                </span>
                            </div>

                            <!-- Kotak Catatan Alasan -->
                            <div class="mt-2.5 bg-[#F8FAFC] border border-[#EDF2F7] rounded-lg px-3 py-2 flex items-center gap-2 text-[11px] text-[#64748B]">
                                <svg class="w-3.5 h-3.5 text-[#94A3B8] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                    <line x1="16" y1="13" x2="8" y2="13"/>
                                    <line x1="16" y1="17" x2="8" y2="17"/>
                                </svg>
                                <span>${item.reason}</span>
                            </div>
                        </div>
                    </div>
                </article>
                `;
            }).join('');

            const selectedCount = trashItems.filter(i => i.checked).length;
            let footerHtml = '';
            if (selectedCount > 0) {
                const bulkPermanentHtml = isSuperAdmin ? `
                    <button type="button" onclick="executeBulkDelete()" class="btn-bulk-permanent px-4 py-1.5 text-[11px] font-semibold flex items-center gap-1.5 cursor-pointer">
                        ${getCustomTrashSvg('w-3.5 h-3.5 text-[#FFE18E] shrink-0')}
                        <span>Hapus permanen terpilih</span>
                    </button>
                ` : '';

                footerHtml = `
                <div class="box-selection-footer px-6 py-3 flex flex-wrap items-center justify-between gap-4">
                    <span class="text-[11px] font-medium text-[#64748B]">
                        ${selectedCount} data dipilih
                    </span>
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="clearSelection()" class="text-[11px] font-semibold text-[#0B2852] hover:underline px-2 py-1 cursor-pointer">
                            Batal
                        </button>
                        <button type="button" onclick="executeBulkRestore()" class="btn-bulk-restore px-4 py-1.5 text-[11px] font-semibold flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-[#FFE18E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 14L4 9l5-5"/>
                                <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/>
                            </svg>
                            <span>Pulihkan terpilih</span>
                        </button>
                        ${bulkPermanentHtml}
                    </div>
                </div>
                `;
            }

            trashListContainer.innerHTML = rowsHtml + footerHtml;
            renderPagination(totalItems, totalPages, startIndex, endIndex);
        }

        function handleTwoStepAction(event, id, actionType) {
            event.stopPropagation();
            if (trashItems.some(item => item.checked)) return;
            if (actionType === 'permanent' && !isSuperAdmin) return;

            const target = trashItems.find(i => i.id === id);
            if (!target) return;

            if (target.armedAction === actionType) {
                trashItems = trashItems.filter(i => i.id !== id);
                if (actionType === 'permanent') {
                    kirimKeServer('DELETE', SAMPAH_URL.hapus, [id]);
                } else {
                    kirimKeServer('POST', SAMPAH_URL.pulihkan, [id]);
                }
            } else {
                trashItems.forEach(i => i.armedAction = null);
                target.armedAction = actionType;
            }
            renderTrashList();
        }

        function toggleCheck(id) {
            const target = trashItems.find(i => i.id === id);
            if (target) {
                target.checked = !target.checked;
                trashItems.forEach(i => i.armedAction = null);
                renderTrashList();
            }
        }

        function clearSelection() {
            trashItems.forEach(item => {
                item.checked = false;
                item.armedAction = null;
            });
            renderTrashList();
        }

        function executeBulkRestore() {
            const keys = trashItems.filter(item => item.checked).map(item => item.id);
            trashItems = trashItems.filter(item => !item.checked);
            kirimKeServer('POST', SAMPAH_URL.pulihkan, keys);
            renderTrashList();
        }

        function executeBulkDelete() {
            if (!isSuperAdmin) return;
            const keys = trashItems.filter(item => item.checked).map(item => item.id);
            trashItems = trashItems.filter(item => !item.checked);
            kirimKeServer('DELETE', SAMPAH_URL.hapus, keys);
            renderTrashList();
        }

        restoreAllBtn.addEventListener('click', () => {
            kirimKeServer('POST', SAMPAH_URL.pulihkanSemua);
            trashItems = [];
            currentPage = 1;
            renderTrashList();
        });

        emptyTrashBtn.addEventListener('click', () => {
            if (!isSuperAdmin) return;
            kirimKeServer('DELETE', SAMPAH_URL.kosongkan);
            trashItems = [];
            currentPage = 1;
            renderTrashList();
        });

        // Reset pencarian: kosongkan kata kunci, jenis = Semua, tanggal = Terbaru
        resetSearchBtn.addEventListener('click', () => {
            searchTrashInput.value = '';
            const opsiSemua = document.querySelector('.dropdown-option[data-value="Semua"]');
            const opsiTerbaru = document.querySelector('.date-dropdown-option[data-date-mode="newest"]');
            if (opsiSemua) opsiSemua.click();
            if (opsiTerbaru) opsiTerbaru.click();
            currentPage = 1;
            renderTrashList();
        });

        searchTrashInput.addEventListener('input', () => {
            currentPage = 1;
            renderTrashList();
        });

        applyRoleUI();
    </script>
</body>
</html>