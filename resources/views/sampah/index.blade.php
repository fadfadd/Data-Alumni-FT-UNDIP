<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sampah - Fakultas Teknik UNDIP</title>
    <!-- Google Font Alexandria -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
                            goldText: '#DFB848',
                            grayText: '#989898',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        * {
            font-family: 'Alexandria', sans-serif;
            box-sizing: border-box;
        }
        body {
            background-color: #FFFFFF;
            color: #0B2852;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }
        /* Sidebar fixed styling */
        .sidebar {
            width: 245px;
            background: linear-gradient(180deg, #09244B 0%, #071C3B 100%);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        /* Active menu box di sidebar dengan teks emas */
        .nav-item-active {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            color: #DFB848;
            font-weight: 600;
        }
        /* Main content offset */
        .main-content {
            margin-left: 245px;
            min-height: 100vh;
            background: #FFFFFF;
            position: relative;
        }
        /* Ambient glow pojok kanan atas: ukuran sedang dengan biru yang diblur halus */
        .ambient-glow {
            position: absolute;
            top: -15px;
            right: -15px;
            width: 345px;
            height: 195px;
            background: radial-gradient(ellipse 90% 88% at 88% 12%, rgba(23, 71, 127, 0.28) 0%, rgba(244, 206, 108, 0.42) 48%, rgba(255, 255, 255, 0) 78%);
            filter: blur(22px);
            pointer-events: none;
            z-index: 1;
        }
        /* Title Sampah efek sticker putih + gradasi */
        .page-main-title {
            position: relative;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: transparent;
            line-height: 1.15;
            display: inline-block;
            user-select: none;
        }
        .page-main-title::before {
            content: attr(data-text);
            position: absolute;
            left: 0;
            top: 0;
            z-index: 1;
            -webkit-text-stroke: 6px #FFFFFF;
            -webkit-text-fill-color: #FFFFFF;
            filter: drop-shadow(0px 2px 5px rgba(11, 40, 82, 0.16));
        }
        .page-main-title::after {
            content: attr(data-text);
            position: absolute;
            left: 0;
            top: 0;
            z-index: 2;
            background: linear-gradient(180deg, #1B5294 0%, #082145 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        /* Tombol Pulihkan semua: putih solid tanpa garis pinggir + bayangan hitam tipis menyebar */
        .btn-pulihkan-semua {
            background: #FFFFFF;
            border: 0 !important;
            outline: none;
            color: #0F172A;
            border-radius: 14px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12), 0 1px 3px rgba(0, 0, 0, 0.06);
            transition: all 0.2s ease;
        }
        .btn-pulihkan-semua:hover {
            background: #FAFAFA;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
        }
        /* Tombol Kosongkan sampah: merah flat solid tanpa gradasi, tanpa garis pinggir + bayangan hitam tipis */
        .btn-kosongkan-sampah {
            background: #A80509;
            border: 0 !important;
            outline: none;
            color: #FFFFFF;
            border-radius: 14px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15), 0 1px 3px rgba(0, 0, 0, 0.08);
            transition: all 0.2s ease;
        }
        .btn-kosongkan-sampah:hover {
            background: #920408;
        }
        /* Panel Box Biru untuk Bar Pencarian & Semua jenis: biru solid tanpa garis pinggir + bayangan hitam tipis */
        .search-navy-box {
            background: #133E74;
            border: 0 !important;
            border-radius: 16px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.14), 0 1px 3px rgba(0, 0, 0, 0.08);
        }
        /* Custom Dropdown Popover (Modern, Rounded, Shadow lembut) */
        .custom-dropdown-menu {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            box-shadow: 0 12px 28px rgba(11, 40, 82, 0.14), 0 4px 10px rgba(0, 0, 0, 0.05);
            transform-origin: top right;
            animation: dropdownFadeIn 0.16s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes dropdownFadeIn {
            from {
                opacity: 0;
                transform: translateY(-6px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        /* Tombol putih ber-border tipis untuk Pulihkan di dalam kartu */
        .btn-outline-white {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            color: #0B2852;
            box-shadow: 0 1px 3px rgba(11, 40, 82, 0.03);
            transition: all 0.2s ease;
        }
        .btn-outline-white:hover {
            background: #F8FAFC;
            border-color: #CBD5E1;
        }
        /* Tombol Merah Outline untuk Permanen */
        .btn-outline-danger {
            background: #FFFBFB;
            border: 1px solid #FECACA;
            color: #DC2626;
            box-shadow: 0 1px 3px rgba(220, 38, 38, 0.03);
            transition: all 0.2s ease;
        }
        .btn-outline-danger:hover {
            background: #FEF2F2;
            border-color: #FCA5A5;
        }
        /* Panel Box Putih untuk Kartu Item dengan garis pinggir biru muda */
        .content-box {
            background: #FFFFFF;
            border: 1px solid #B7CEE8;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(23, 71, 127, 0.03);
        }
        /* Custom Checkbox */
        .custom-checkbox {
            appearance: none;
            -webkit-appearance: none;
            width: 16px;
            height: 16px;
            border: 1.5px solid #CBD5E1;
            border-radius: 4px;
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
            left: 4.5px;
            top: 1.5px;
            width: 5px;
            height: 9px;
            border: solid #FFFFFF;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background: #989898;
            border-radius: 9999px;
        }
    </style>
</head>
<body class="antialiased">

    <!-- SIDEBAR FIXED -->
    <aside class="sidebar text-white select-none">
        <div class="px-5 pt-7 pb-4 overflow-y-auto">
            <!-- UNDIP Logo & Header -->
            <div class="flex flex-col items-center text-center mb-7">
                <div class="w-16 h-16 mb-2.5 flex items-center justify-center">
                    <svg viewBox="0 0 120 128" class="w-full h-full drop-shadow-md">
                        <path d="M60 4 L112 28 L100 94 L60 122 L20 94 L8 28 Z" fill="#071934" stroke="#FFFFFF" stroke-width="3.5"/>
                        <path d="M60 10 L106 32 L95 90 L60 115 L25 90 L14 32 Z" fill="none" stroke="#FFE18E" stroke-width="2.2"/>
                        <circle cx="60" cy="59" r="31" fill="#FFFFFF" stroke="#0B2852" stroke-width="2.5"/>
                        <path d="M60 32 C64 42, 66 49, 60 59 C54 49, 56 42, 60 32 Z" fill="#D97706"/>
                        <path d="M43 65 Q60 48 77 65 Q60 76 43 65 Z" fill="#17477F"/>
                        <circle cx="60" cy="58" r="6" fill="#FFE18E" stroke="#0B2852" stroke-width="1.5"/>
                        <path d="M34 76 C27 65, 28 50, 37 41" fill="none" stroke="#FFE18E" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M86 76 C93 65, 92 50, 83 41" fill="none" stroke="#FFE18E" stroke-width="2.5" stroke-linecap="round"/>
                        <path d="M34 94 Q60 104 86 94" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <h2 class="text-[11px] font-medium tracking-[0.14em] text-white/95 leading-tight uppercase">UNIVERSITAS</h2>
                <h3 class="text-[12.5px] font-semibold tracking-[0.08em] text-white leading-snug uppercase mt-0.5">DIPONEGORO</h3>
            </div>

            <!-- Navigation Menu -->
            <nav class="space-y-4 text-[11px]">
                <!-- RINGKASAN -->
                <div>
                    <div class="px-2.5 mb-1.5 text-[8.5px] font-semibold tracking-[0.14em] text-[#6E8EB5] uppercase">RINGKASAN</div>
                    <ul>
                        <li>
                            <a href="#" class="flex items-center gap-3 px-3 py-2 text-[#DCE8F8]/55 hover:text-white transition">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                                <span>Dashboard</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- DATA ALUMNI -->
                <div>
                    <div class="px-2.5 mb-1.5 text-[8.5px] font-semibold tracking-[0.14em] text-[#6E8EB5] uppercase">DATA ALUMNI</div>
                    <ul class="space-y-0.5">
                        <li>
                            <a href="#" class="flex items-center gap-3 px-3 py-2 text-[#DCE8F8]/55 hover:text-white transition">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                                <span>Data Alumni</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-3 px-3 py-2 text-[#DCE8F8]/55 hover:text-white transition">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
                                <span>Program Studi</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- OPERASIONAL -->
                <div>
                    <div class="px-2.5 mb-1.5 text-[8.5px] font-semibold tracking-[0.14em] text-[#6E8EB5] uppercase">OPERASIONAL</div>
                    <ul class="space-y-0.5">
                        <li>
                            <a href="#" class="flex items-center justify-between px-3 py-2 text-[#DCE8F8]/55 hover:text-white transition">
                                <span class="flex items-center gap-3">
                                    <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/></svg>
                                    <span>Notifikasi</span>
                                </span>
                                <span class="w-4 h-4 bg-[#FFE18E] text-[#0B2852] font-extrabold text-[9px] rounded-full flex items-center justify-center">4</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center justify-between px-3 py-2 text-[#DCE8F8]/55 hover:text-white transition">
                                <span class="flex items-center gap-3">
                                    <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm-2.5 14.5l-3-3 1.06-1.06L11.5 14.38l4.44-4.44L17 11l-5.5 5.5z"/></svg>
                                    <span>Verifikasi Data</span>
                                </span>
                                <span class="w-4 h-4 bg-[#FFE18E] text-[#0B2852] font-extrabold text-[9px] rounded-full flex items-center justify-center">5</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-3 px-3 py-2 text-[#DCE8F8]/55 hover:text-white transition">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                                <span>Laporan dan Grafik</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-3 px-3 py-2 text-[#DCE8F8]/55 hover:text-white transition">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M13 3c-4.97 0-9 4.03-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42C8.27 19.99 10.51 21 13 21c4.97 0 9-4.03 9-9s-4.03-9-9-9zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
                                <span>Riwayat Aktivitas</span>
                            </a>
                        </li>
                        <li>
                            <!-- Menu Sampah Aktif dengan ikon putih & teks emas -->
                            <a href="#" class="nav-item-active flex items-center gap-3 px-3 py-2.5">
                                <svg class="w-4 h-4 text-white fill-current shrink-0" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                                <span>Sampah</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- ADMINISTRASI -->
                <div>
                    <div class="px-2.5 mb-1.5 text-[8.5px] font-semibold tracking-[0.14em] text-[#6E8EB5] uppercase">ADMINISTRASI</div>
                    <ul class="space-y-0.5">
                        <li>
                            <a href="#" class="flex items-center gap-3 px-3 py-2 text-[#DCE8F8]/55 hover:text-white transition">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/></svg>
                                <span>Kelola Admin</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="flex items-center gap-3 px-3 py-2 text-[#DCE8F8]/55 hover:text-white transition">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                <span>Profil</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        <!-- Bottom Admin Card & Version -->
        <div class="px-4 pb-4 pt-2">
            <div class="bg-white rounded-xl p-2.5 flex items-center gap-2.5 shadow-md">
                <div class="w-8 h-8 rounded-full bg-gradient-to-b from-[#09244B] to-[#16457C] text-white font-semibold text-[10px] flex items-center justify-center shrink-0">
                    DP
                </div>
                <div class="min-w-0">
                    <div class="text-[10.5px] font-bold text-[#0B2852] truncate">Dr. Ratna Puspita</div>
                    <div class="text-[9px] text-[#989898] truncate">Super Admin</div>
                </div>
            </div>
            <div class="text-center text-[8.5px] text-[#6E8EB5] mt-2 tracking-wider">SIDA 2026</div>
        </div>
    </aside>

    <!-- MAIN CONTENT WORKSPACE -->
    <main class="main-content px-8 py-6">
        <!-- Ambient Glow Background -->
        <div class="ambient-glow"></div>

        <!-- HEADER SECTION -->
        <div class="relative z-10 flex items-end justify-between gap-4 mb-6">
            <!-- Kiri: Breadcrumb, Title Sticker, Subtitle -->
            <div class="pt-0.5">
                <div class="text-[11.5px] font-normal text-[#989898] mb-1">
                    Fakultas Teknik &nbsp;&gt;&nbsp; <span class="text-[#DFB848] font-semibold">Sampah</span>
                </div>
                <h1 class="page-main-title" data-text="Sampah">Sampah</h1>
                <p class="text-[13.5px] text-[#989898] mt-1.5 font-normal leading-snug">
                    Data yang dihapus masih dapat dipulihkan. Penghapusan permanen<br>
                    <span class="whitespace-nowrap">hanya dapat dilakukan oleh Superadmin</span>
                </p>
            </div>

            <!-- Kanan: Baris 1 (Bell Cutout Gradasi + Dp), Baris 2 (Pulihkan semua + Kosongkan sampah sejajar bawah) -->
            <div class="flex flex-col items-end justify-between self-stretch shrink-0">
                <!-- Baris 1 -->
                <div class="flex items-center gap-3.5">
                    <button class="relative p-1 hover:opacity-85 transition cursor-pointer" aria-label="Notifikasi">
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
                    <div class="w-9 h-9 rounded-full bg-gradient-to-b from-[#09244B] to-[#16457C] text-white font-semibold text-xs shadow-sm flex items-center justify-center cursor-pointer">
                        Dp
                    </div>
                </div>

                <!-- Baris 2: Sejajar bawah dengan teks keterangan sebelah kiri -->
                <div class="flex items-center gap-3 mt-4">
                    <!-- Tombol Pulihkan semua -->
                    <button id="restoreAllBtn" type="button" class="btn-pulihkan-semua px-4 py-2.5 text-[11.5px] font-medium flex items-center gap-2.5 cursor-pointer">
                        <svg class="w-4 h-4 text-[#0F172A] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 14L4 9l5-5"/>
                            <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/>
                        </svg>
                        <span>Pulihkan semua</span>
                    </button>

                    <!-- Tombol Kosongkan sampah -->
                    <button id="emptyTrashBtn" type="button" class="btn-kosongkan-sampah px-4 py-2.5 text-[11.5px] font-medium flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4 text-white shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                            <line x1="10" y1="11" x2="10" y2="17"/>
                            <line x1="14" y1="11" x2="14" y2="17"/>
                        </svg>
                        <span>Kosongkan sampah</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- SEARCH & FILTER PANEL -->
        <section class="relative z-20 search-navy-box p-4 mb-4">
            <div class="flex flex-wrap items-center gap-3">
                <!-- Input Cari -->
                <div class="relative flex-1 min-w-[260px]">
                    <svg class="w-4 h-4 text-[#989898] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                    </svg>
                    <input id="searchTrashInput" type="text" placeholder="Cari nama, NIM, atau program studi yang dihapus..." class="w-full pl-10 pr-4 py-2.5 text-[11.5px] text-[#0B2852] placeholder-[#989898] bg-white border-0 rounded-xl focus:outline-none focus:ring-2 focus:ring-white/40 transition">
                </div>

                <!-- CUSTOM DROPDOWN MODERN -->
                <div id="customTypeDropdown" class="relative w-[178px] select-none">
                    <button id="dropdownTriggerBtn" type="button" aria-haspopup="listbox" aria-expanded="false" class="w-full bg-white rounded-xl px-4 py-2.5 text-[11.5px] font-medium text-[#0F172A] flex items-center justify-between gap-2 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-white/40 cursor-pointer">
                        <span id="dropdownSelectedLabel">Semua jenis</span>
                        <svg id="dropdownChevron" class="w-4 h-4 text-[#0F172A] transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Menu Popover Bulat & Rapi -->
                    <div id="dropdownMenuList" role="listbox" class="custom-dropdown-menu hidden absolute right-0 top-[calc(100%+8px)] w-full p-1.5 z-40">
                        <button type="button" data-value="Semua" class="dropdown-option w-full flex items-center justify-between px-3 py-2 rounded-lg text-[11px] font-semibold text-[#0B2852] bg-[#EDF4FC] transition cursor-pointer">
                            <span>Semua jenis</span>
                            <svg class="check-icon w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                        <button type="button" data-value="Alumni" class="dropdown-option w-full flex items-center justify-between px-3 py-2 rounded-lg text-[11px] font-medium text-[#0F172A] hover:bg-slate-100 mt-0.5 transition cursor-pointer">
                            <span>Alumni</span>
                            <svg class="check-icon hidden w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                        <button type="button" data-value="Program Studi" class="dropdown-option w-full flex items-center justify-between px-3 py-2 rounded-lg text-[11px] font-medium text-[#0F172A] hover:bg-slate-100 mt-0.5 transition cursor-pointer">
                            <span>Program Studi</span>
                            <svg class="check-icon hidden w-3.5 h-3.5 text-[#17477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- DAFTAR ITEM SAMPAH -->
        <section id="trashListContainer" class="relative z-10 space-y-3 mb-6">
            <!-- Item akan dirender melalui JavaScript -->
        </section>

        <!-- EMPTY STATE -->
        <section id="emptyTrashState" class="hidden relative z-10 content-box min-h-[280px] flex flex-col items-center justify-center text-center p-8">
            <div class="w-11 h-11 rounded-full bg-[#F1F5F9] flex items-center justify-center text-[#989898] mb-3.5">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                </svg>
            </div>
            <h2 class="text-[13px] font-bold text-[#0B2852]">Tidak ada data di sampah</h2>
            <p class="text-[10.5px] text-[#989898] mt-1">Data yang sesuai pencarian tidak ditemukan atau semua data sudah dibersihkan.</p>
        </section>
    </main>

    <script>
        let trashItems = [
            {
                id: 1,
                initials: 'RF',
                name: 'Reza Fahlevi',
                nim: '21030122200012',
                prodi: 'Teknik Mesin',
                category: 'Alumni',
                deletedBy: 'Dr. Ratna Puspita',
                reason: 'salah input',
                deletedAt: '22 Nov 2026 · 19:10',
                checked: false
            },
            {
                id: 2,
                initials: 'NA',
                name: 'Nadia Aulia Putri',
                nim: '21060121130045',
                prodi: 'Teknik Elektro',
                category: 'Alumni',
                deletedBy: 'Dr. Ratna Puspita',
                reason: 'data ganda saat impor CSV',
                deletedAt: '23 Nov 2026 · 10:25',
                checked: false
            },
            {
                id: 3,
                initials: 'BS',
                name: 'Bagas Saputra',
                nim: '21010120140089',
                prodi: 'Teknik Sipil',
                category: 'Alumni',
                deletedBy: 'Admin Akademik FT',
                reason: 'NIM tidak terdaftar pada yudisium',
                deletedAt: '24 Nov 2026 · 14:42',
                checked: false
            },
            {
                id: 4,
                initials: 'TI',
                name: 'Teknik Industri (Kurikulum Lama 2018)',
                nim: 'PRODI-TI-2018',
                prodi: 'Departemen Teknik Industri',
                category: 'Program Studi',
                deletedBy: 'Dr. Ratna Puspita',
                reason: 'duplikat kode program studi lama',
                deletedAt: '25 Nov 2026 · 08:15',
                checked: false
            },
            {
                id: 5,
                initials: 'CK',
                name: 'Clarissa Kusumawardhani',
                nim: '21050122120031',
                prodi: 'Teknik Kimia',
                category: 'Alumni',
                deletedBy: 'Admin Akademik FT',
                reason: 'salah input tahun kelulusan',
                deletedAt: '25 Nov 2026 · 16:04',
                checked: false
            },
            {
                id: 6,
                initials: 'TK',
                name: 'Teknik Komputer (Kelas Internasional)',
                nim: 'PRODI-TKE-IUP',
                prodi: 'Departemen Teknik Komputer',
                category: 'Program Studi',
                deletedBy: 'Dr. Ratna Puspita',
                reason: 'penggabungan data master prodi',
                deletedAt: '26 Nov 2026 · 09:50',
                checked: false
            }
        ];

        let selectedType = 'Semua';

        const trashListContainer = document.getElementById('trashListContainer');
        const emptyTrashState = document.getElementById('emptyTrashState');
        const searchTrashInput = document.getElementById('searchTrashInput');
        const restoreAllBtn = document.getElementById('restoreAllBtn');
        const emptyTrashBtn = document.getElementById('emptyTrashBtn');

        // Custom Dropdown Elements
        const customTypeDropdown = document.getElementById('customTypeDropdown');
        const dropdownTriggerBtn = document.getElementById('dropdownTriggerBtn');
        const dropdownSelectedLabel = document.getElementById('dropdownSelectedLabel');
        const dropdownChevron = document.getElementById('dropdownChevron');
        const dropdownMenuList = document.getElementById('dropdownMenuList');
        const dropdownOptions = document.querySelectorAll('.dropdown-option');

        function toggleDropdown(forceState) {
            const isOpen = forceState !== undefined ? forceState : dropdownMenuList.classList.contains('hidden');
            if (isOpen) {
                dropdownMenuList.classList.remove('hidden');
                dropdownChevron.classList.add('rotate-180');
                dropdownTriggerBtn.setAttribute('aria-expanded', 'true');
            } else {
                dropdownMenuList.classList.add('hidden');
                dropdownChevron.classList.remove('rotate-180');
                dropdownTriggerBtn.setAttribute('aria-expanded', 'false');
            }
        }

        dropdownTriggerBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleDropdown();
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
                        opt.classList.remove('text-[#0F172A]', 'font-medium', 'hover:bg-slate-100');
                        checkIcon.classList.remove('hidden');
                    } else {
                        opt.classList.remove('bg-[#EDF4FC]', 'text-[#0B2852]', 'font-semibold');
                        opt.classList.add('text-[#0F172A]', 'font-medium', 'hover:bg-slate-100');
                        checkIcon.classList.add('hidden');
                    }
                });

                toggleDropdown(false);
                renderTrashList();
            });
        });

        document.addEventListener('click', (e) => {
            if (!customTypeDropdown.contains(e.target)) {
                toggleDropdown(false);
            }
        });

        function renderTrashList() {
            const keyword = searchTrashInput.value.trim().toLowerCase();

            const filtered = trashItems.filter(item => {
                const matchKeyword =
                    item.name.toLowerCase().includes(keyword) ||
                    item.nim.toLowerCase().includes(keyword) ||
                    item.prodi.toLowerCase().includes(keyword) ||
                    item.reason.toLowerCase().includes(keyword) ||
                    item.deletedBy.toLowerCase().includes(keyword);
                const matchType = selectedType === 'Semua' || item.category === selectedType;
                return matchKeyword && matchType;
            });

            if (filtered.length === 0) {
                trashListContainer.innerHTML = '';
                trashListContainer.classList.add('hidden');
                emptyTrashState.classList.remove('hidden');
                return;
            }

            emptyTrashState.classList.add('hidden');
            trashListContainer.classList.remove('hidden');

            trashListContainer.innerHTML = filtered.map(item => `
                <div class="content-box px-5 py-4 flex flex-wrap items-center justify-between gap-4 transition hover:border-[#93B4DB]">
                    <!-- Kiri: Checkbox + Avatar + Info -->
                    <div class="flex items-start gap-3.5">
                        <div class="pt-2.5">
                            <input type="checkbox" ${item.checked ? 'checked' : ''} onchange="toggleCheck(${item.id})" class="custom-checkbox" aria-label="Pilih ${item.name}">
                        </div>

                        <!-- Avatar Lingkaran Abu-abu Kebiruan -->
                        <div class="w-9 h-9 rounded-full bg-[#EDF1F7] text-[#0B2852] font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">
                            ${item.initials}
                        </div>

                        <!-- Detail Data -->
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-[12px] font-bold text-[#0B2852]">
                                    ${item.name} (${item.nim}) - ${item.prodi}
                                </span>
                                <span class="bg-[#F1F5F9] text-[#64748B] text-[9px] font-semibold px-2 py-0.5 rounded-md">
                                    ${item.category}
                                </span>
                            </div>
                            <div class="text-[10px] text-[#989898] mt-1 leading-snug">
                                dihapus oleh ${item.deletedBy}
                            </div>
                            <div class="text-[10px] text-[#989898] leading-snug">
                                Alasan: ${item.reason}
                            </div>
                            <div class="text-[9.5px] text-[#989898] mt-1.5">
                                ${item.deletedAt}
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: Tombol Pulihkan & Permanen -->
                    <div class="flex items-center gap-2 ml-auto">
                        <button type="button" onclick="restoreItem(${item.id})" class="btn-outline-white rounded-lg px-3 py-1.5 text-[10px] font-semibold flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-3 h-3 text-[#0B2852]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 14L4 9l5-5"/>
                                <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/>
                            </svg>
                            <span>Pulihkan</span>
                        </button>
                        <button type="button" onclick="deletePermanent(${item.id})" class="btn-outline-danger rounded-lg px-3 py-1.5 text-[10px] font-semibold cursor-pointer">
                            Permanen
                        </button>
                    </div>
                </div>
            `).join('');
        }

        function toggleCheck(id) {
            const target = trashItems.find(i => i.id === id);
            if (target) target.checked = !target.checked;
        }

        function restoreItem(id) {
            trashItems = trashItems.filter(i => i.id !== id);
            renderTrashList();
        }

        function deletePermanent(id) {
            trashItems = trashItems.filter(i => i.id !== id);
            renderTrashList();
        }

        restoreAllBtn.addEventListener('click', () => {
            trashItems = [];
            renderTrashList();
        });

        emptyTrashBtn.addEventListener('click', () => {
            trashItems = [];
            renderTrashList();
        });

        searchTrashInput.addEventListener('input', renderTrashList);

        renderTrashList();
    </script>
</body>
</html>