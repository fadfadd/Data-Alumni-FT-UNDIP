<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alumni - Fakultas Teknik UNDIP</title>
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
        /* Active menu box di sidebar */
        .nav-item-active {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            color: #FFFFFF;
            font-weight: 600;
        }
        /* Main content offset */
        .main-content {
            margin-left: 245px;
            min-height: 100vh;
            background: #FFFFFF;
            position: relative;
        }
        /* Ambient glow pojok kanan atas */
        .ambient-glow {
            position: absolute;
            top: 0;
            right: 0;
            width: 520px;
            height: 220px;
            background: radial-gradient(ellipse at 95% 0%, rgba(23, 71, 127, 0.35) 0%, rgba(246, 206, 98, 0.45) 45%, rgba(255, 255, 255, 0) 78%);
            pointer-events: none;
            z-index: 1;
        }
        /* Title Data Alumni efek sticker putih + gradasi */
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
        /* Tombol putih ber-border tipis */
        .btn-outline-white {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            color: #0B2852;
            box-shadow: 0 2px 6px rgba(11, 40, 82, 0.04);
            transition: all 0.2s ease;
        }
        .btn-outline-white:hover {
            background: #F8FAFC;
            border-color: #CBD5E1;
        }
        /* Tombol Biru Gradasi */
        .btn-navy-grad {
            background: linear-gradient(180deg, #184982 0%, #0B2852 100%);
            border: 1px solid #0B2852;
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(11, 40, 82, 0.2);
            transition: all 0.2s ease;
        }
        .btn-navy-grad:hover {
            filter: brightness(1.06);
        }
        /* Panel Filter & Empty State */
        .content-box {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(11, 40, 82, 0.03);
        }
        /* Datepicker Popover */
        .datepicker-popover {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(11, 40, 82, 0.14);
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
                            <a href="#" class="nav-item-active flex items-center gap-3 px-3 py-2.5">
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
                            <a href="#" class="flex items-center gap-3 px-3 py-2 text-[#DCE8F8]/55 hover:text-white transition">
                                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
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
        <div class="relative z-10 flex items-start justify-between gap-4 mb-6">
            <!-- Kiri: Breadcrumb, Title Sticker, Subtitle -->
            <div class="pt-0.5 max-w-[460px]">
                <div class="text-[11.5px] font-normal text-[#989898] mb-1">
                    Fakultas Teknik &nbsp;&gt;&nbsp; <span class="text-[#DFB848] font-semibold">Data Alumni</span>
                </div>
                <h1 class="page-main-title" data-text="Data Alumni">Data Alumni</h1>
                <p class="text-[12px] text-[#989898] mt-1 font-normal leading-relaxed">
                    Kelola seluruh data alumni Fakultas Teknik. Gunakan pencarian dan filter untuk menemukan data lebih cepat
                </p>
            </div>

            <!-- Kanan: Baris 1 (Bell Cutout Gradasi + Dp), Baris 2 (Import + Tambah Alumni) -->
            <div class="flex flex-col items-end gap-3.5">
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

                <!-- Baris 2 -->
                <div class="flex items-center gap-2.5">
                    <!-- Tombol Import -->
                    <button class="btn-outline-white rounded-lg px-3.5 py-2 text-[11px] font-semibold flex items-center gap-2 cursor-pointer">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                            <path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM14 13v4h-4v-4H7l5-5 5 5h-3z"/>
                        </svg>
                        <span>Import</span>
                    </button>

                    <!-- Tombol Tambah Alumni -->
                    <button class="btn-navy-grad rounded-lg px-4 py-2 text-[11px] font-semibold flex items-center gap-1.5 cursor-pointer">
                        <span class="text-xs font-bold leading-none">+</span>
                        <span>Tambah Alumni</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- SEARCH & FILTER PANEL -->
        <section class="relative z-20 content-box p-5 mb-5">
            <!-- Baris Pencarian & Tombol Filter / Export -->
            <div class="flex flex-wrap items-center gap-3">
                <div class="relative flex-1 min-w-[260px]">
                    <svg class="w-4 h-4 text-[#989898] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                    </svg>
                    <input id="searchInput" type="text" placeholder="Cari nama atau NIM di seluruh program studi..." class="w-full pl-10 pr-4 py-2.5 text-[11.5px] text-[#0B2852] placeholder-[#989898] bg-white border border-[#E2E8F0] rounded-lg focus:outline-none focus:border-[#17477F] transition">
                </div>

                <!-- Tombol Filter (Default tidak biru / putih outline, berubah biru saat diklik) -->
                <button id="toggleFilterBtn" type="button" aria-expanded="false" class="btn-outline-white rounded-lg px-4 py-2.5 text-[11px] font-semibold flex items-center gap-2 cursor-pointer">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/>
                    </svg>
                    <span>Filter</span>
                </button>

                <button type="button" class="btn-outline-white rounded-lg px-4 py-2.5 text-[11px] font-semibold flex items-center gap-2 cursor-pointer">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"/>
                    </svg>
                    <span>Export</span>
                </button>
            </div>

            <!-- AREA FILTER BAWAH (Hidden secara default, muncul ketika tombol Filter diklik) -->
            <div id="filterDrawer" class="hidden mt-4 pt-1">
                <!-- Baris 5 Kolom Filter -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <!-- Program studi -->
                    <div>
                        <label class="block text-[9.5px] font-semibold text-[#0B2852] mb-1">Program studi</label>
                        <div class="relative">
                            <select id="filterProdi" class="w-full appearance-none bg-white border border-[#E2E8F0] rounded-lg px-3 py-2 text-[10.5px] text-[#0B2852] font-medium focus:outline-none focus:border-[#17477F] cursor-pointer">
                                <option value="Semua">Semua Program Studi</option>
                                <option value="Arsitektur" selected>Arsitektur</option>
                                <option value="Teknik Sipil">Teknik Sipil</option>
                                <option value="Teknik Mesin">Teknik Mesin</option>
                                <option value="Teknik Elektro">Teknik Elektro</option>
                                <option value="Teknik Kimia">Teknik Kimia</option>
                                <option value="Teknik Industri">Teknik Industri</option>
                                <option value="Perencanaan Wilayah dan Kota">Perencanaan Wilayah dan Kota</option>
                                <option value="Teknik Lingkungan">Teknik Lingkungan</option>
                            </select>
                            <svg class="w-3.5 h-3.5 text-[#989898] absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Angkatan -->
                    <div>
                        <label class="block text-[9.5px] font-semibold text-[#0B2852] mb-1">Angkatan</label>
                        <div class="relative">
                            <select id="filterAngkatan" class="w-full appearance-none bg-white border border-[#E2E8F0] rounded-lg px-3 py-2 text-[10.5px] text-[#0B2852] font-medium focus:outline-none focus:border-[#17477F] cursor-pointer">
                                <option value="Semua">Semua</option>
                                <option value="2022" selected>2022</option>
                                <option value="2021">2021</option>
                                <option value="2020">2020</option>
                                <option value="2019">2019</option>
                            </select>
                            <svg class="w-3.5 h-3.5 text-[#989898] absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Tahun lulus -->
                    <div>
                        <label class="block text-[9.5px] font-semibold text-[#0B2852] mb-1">Tahun lulus</label>
                        <div class="relative">
                            <select id="filterLulus" class="w-full appearance-none bg-white border border-[#E2E8F0] rounded-lg px-3 py-2 text-[10.5px] text-[#0B2852] font-medium focus:outline-none focus:border-[#17477F] cursor-pointer">
                                <option value="Semua">Semua</option>
                                <option value="2026">2026</option>
                                <option value="2025" selected>2025</option>
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
                            </select>
                            <svg class="w-3.5 h-3.5 text-[#989898] absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Input dari + Popover Kalender -->
                    <div class="relative">
                        <label class="block text-[9.5px] font-semibold text-[#0B2852] mb-1">Input dari</label>
                        <button id="dateFromBtn" type="button" class="w-full flex items-center justify-between bg-white border border-[#E2E8F0] rounded-lg px-3 py-2 text-[10.5px] text-[#989898] focus:outline-none focus:border-[#17477F] cursor-pointer">
                            <span id="dateFromText">dd/mm/yyyy</span>
                            <svg class="w-3.5 h-3.5 text-[#989898]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </button>

                        <!-- POPOVER KALENDER NOVEMBER 2026 -->
                        <div id="calendarPopover" class="datepicker-popover hidden w-[228px] p-3.5 absolute left-0 top-[calc(100%+6px)] z-30 select-none">
                            <!-- Header Bulan & Navigasi -->
                            <div class="flex items-center justify-between mb-2.5">
                                <button type="button" class="flex items-center gap-1 text-[10px] font-bold text-[#0B2852] cursor-pointer">
                                    <span>November 2026</span>
                                    <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 20 20"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
                                </button>
                                <div class="flex items-center gap-1.5 text-[#0B2852]">
                                    <button type="button" class="p-0.5 hover:bg-slate-100 rounded cursor-pointer" title="Bulan sebelumnya">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                                    </button>
                                    <button type="button" class="p-0.5 hover:bg-slate-100 rounded cursor-pointer" title="Bulan berikutnya">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Nama Hari -->
                            <div class="grid grid-cols-7 text-center text-[8.5px] font-medium text-[#989898] mb-1.5">
                                <span>Su</span>
                                <span>Mo</span>
                                <span>Tu</span>
                                <span>We</span>
                                <span>Th</span>
                                <span>Fr</span>
                                <span>Sa</span>
                            </div>

                            <!-- Grid Tanggal November 2026 -->
                            <div id="calendarDays" class="grid grid-cols-7 gap-y-1 text-center text-[9px] font-medium text-[#0B2852]">
                                <button type="button" data-day="1" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">1</button>
                                <button type="button" data-day="2" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">2</button>
                                <button type="button" data-day="3" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">3</button>
                                <button type="button" data-day="4" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">4</button>
                                <button type="button" data-day="5" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">5</button>
                                <button type="button" data-day="6" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">6</button>
                                <button type="button" data-day="7" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">7</button>
                                <button type="button" data-day="8" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">8</button>
                                <button type="button" data-day="9" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">9</button>
                                <button type="button" data-day="10" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">10</button>
                                <button type="button" data-day="11" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">11</button>
                                <button type="button" data-day="12" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">12</button>
                                <button type="button" data-day="13" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">13</button>
                                <button type="button" data-day="14" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">14</button>
                                <button type="button" data-day="15" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">15</button>
                                <button type="button" data-day="16" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">16</button>
                                <button type="button" data-day="17" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">17</button>
                                <button type="button" data-day="18" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">18</button>
                                <button type="button" data-day="19" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">19</button>
                                <button type="button" data-day="20" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">20</button>
                                <button type="button" data-day="21" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">21</button>
                                <button type="button" data-day="22" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">22</button>
                                <button type="button" data-day="23" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center bg-[#2563EB] text-white font-semibold cursor-pointer">23</button>
                                <button type="button" data-day="24" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">24</button>
                                <button type="button" data-day="25" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">25</button>
                                <button type="button" data-day="26" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">26</button>
                                <button type="button" data-day="27" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">27</button>
                                <button type="button" data-day="28" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">28</button>
                                <button type="button" data-day="29" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">29</button>
                                <button type="button" data-day="30" class="cal-day h-6 w-6 mx-auto rounded flex items-center justify-center hover:bg-slate-100 cursor-pointer">30</button>
                                <span class="h-6 w-6 mx-auto flex items-center justify-center text-[#989898]/60">1</span>
                                <span class="h-6 w-6 mx-auto flex items-center justify-center text-[#989898]/60">2</span>
                                <span class="h-6 w-6 mx-auto flex items-center justify-center text-[#989898]/60">3</span>
                                <span class="h-6 w-6 mx-auto flex items-center justify-center text-[#989898]/60">4</span>
                                <span class="h-6 w-6 mx-auto flex items-center justify-center text-[#989898]/60">5</span>
                                <span class="h-6 w-6 mx-auto flex items-center justify-center text-[#989898]/60">6</span>
                                <span class="h-6 w-6 mx-auto flex items-center justify-center text-[#989898]/60">7</span>
                                <span class="h-6 w-6 mx-auto flex items-center justify-center text-[#989898]/60">8</span>
                                <span class="h-6 w-6 mx-auto flex items-center justify-center text-[#989898]/60">9</span>
                                <span class="h-6 w-6 mx-auto flex items-center justify-center text-[#989898]/60">10</span>
                                <span class="h-6 w-6 mx-auto flex items-center justify-center text-[#989898]/60">11</span>
                                <span class="h-6 w-6 mx-auto flex items-center justify-center text-[#989898]/60">12</span>
                            </div>

                            <!-- Footer Kalender: Clear & Today -->
                            <div class="flex items-center justify-between pt-2.5 mt-2 border-t border-slate-100 text-[9px] font-medium text-[#2563EB]">
                                <button id="calClearBtn" type="button" class="hover:underline cursor-pointer">Clear</button>
                                <button id="calTodayBtn" type="button" class="hover:underline cursor-pointer">Today</button>
                            </div>
                        </div>
                    </div>

                    <!-- Sampai -->
                    <div>
                        <label class="block text-[9.5px] font-semibold text-[#0B2852] mb-1">Sampai</label>
                        <div class="relative">
                            <input id="dateToInput" type="text" placeholder="dd/mm/yyyy" class="w-full bg-white border border-[#E2E8F0] rounded-lg px-3 py-2 text-[10.5px] text-[#0B2852] placeholder-[#989898] focus:outline-none focus:border-[#17477F]">
                            <svg class="w-3.5 h-3.5 text-[#989898] absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </div>
                        <div class="text-right mt-1">
                            <button id="resetAllTopBtn" type="button" class="text-[9px] font-semibold text-[#0B2852] hover:underline cursor-pointer">Reset semua filter</button>
                        </div>
                    </div>
                </div>

                <!-- Baris Filter Aktif (Chips) -->
                <div id="activeFilterRow" class="flex flex-wrap items-center gap-2 mt-2">
                    <span class="text-[9.5px] text-[#989898] mr-1">Filter aktif :</span>
                    <div id="filterChipsContainer" class="flex flex-wrap items-center gap-2">
                        <!-- Chips dirender otomatis dari state filter -->
                    </div>
                </div>
            </div>
        </section>

        <!-- HASIL PENCARIAN (EMPTY STATE / TABEL DATA ALUMNI) -->
        <section id="resultsSection" class="relative z-10 content-box min-h-[370px] overflow-hidden mb-6">
            <!-- Empty State View -->
            <div id="emptyStateView" class="min-h-[370px] flex flex-col items-center justify-center text-center p-8">
                <div class="w-11 h-11 rounded-full bg-[#F1F5F9] flex items-center justify-center text-[#989898] mb-3.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                    </svg>
                </div>
                <h2 class="text-[13px] font-bold text-[#0B2852]">Data alumni tidak ditemukan</h2>
                <p class="text-[10.5px] text-[#989898] mt-1">Coba ubah kata kunci atau hapus beberapa filter yang aktif.</p>
                <button id="resetSearchBtn" type="button" class="btn-outline-white rounded-lg px-4 py-2 text-[10.5px] font-semibold mt-4 cursor-pointer">
                    Reset pencarian
                </button>
            </div>

            <!-- Table Data View (Muncul saat pencarian / filter cocok dengan data) -->
            <div id="tableStateView" class="hidden">
                <div class="px-5 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <div class="text-[11px] font-semibold text-[#0B2852]">
                        Menampilkan <span id="resultCount" class="text-[#17477F] font-bold">0</span> data alumni
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[740px]">
                        <thead>
                            <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-[10.5px] font-semibold text-[#0B2852]">
                                <th class="py-3 pl-5 pr-2 w-[54px]"></th>
                                <th class="py-3 px-2">Alumni</th>
                                <th class="py-3 px-2">Nomor alumni</th>
                                <th class="py-3 px-2">Program studi</th>
                                <th class="py-3 px-2">Angkatan</th>
                                <th class="py-3 px-2">Tahun lulus</th>
                                <th class="py-3 pl-2 pr-5">Diinput oleh</th>
                            </tr>
                        </thead>
                        <tbody id="alumniTableBody" class="divide-y divide-[#F1F5F9] text-[11px]">
                            <!-- Baris alumni dirender via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <script>
        // Data Alumni Fakultas Teknik UNDIP
        const alumniDatabase = [
            { initials: 'RF', name: 'Reza Fahlevi', nim: '21030122200012', nomorAlumni: 'ALM-MSN-2026-002', prodi: 'Teknik Mesin', angkatan: '2022', lulus: '2026', inputBy: 'Rina Kusuma', inputDate: '28 Okt 2026' },
            { initials: 'SP', name: 'Salsabila Putri', nim: '21060122200006', nomorAlumni: 'ALM-IND-2026-001', prodi: 'Teknik Industri', angkatan: '2022', lulus: '2026', inputBy: 'Rina Kusuma', inputDate: '21 Okt 2026' },
            { initials: 'AB', name: 'Arif Budiman', nim: '21050122200005', nomorAlumni: 'ALM-KIM-2026-001', prodi: 'Teknik Kimia', angkatan: '2022', lulus: '2026', inputBy: 'Dimas Prasetya', inputDate: '17 Okt 2026' },
            { initials: 'AR', name: 'Anisa Rahma', nim: '21040122200004', nomorAlumni: 'ALM-ELK-2026-001', prodi: 'Teknik Elektro', angkatan: '2022', lulus: '2026', inputBy: 'Fajar Nugraha', inputDate: '12 Okt 2026' },
            { initials: 'BK', name: 'Bagas Kurniawan', nim: '21030122200003', nomorAlumni: 'ALM-MSN-2026-001', prodi: 'Teknik Mesin', angkatan: '2022', lulus: '2026', inputBy: 'Rina Kusuma', inputDate: '12 Okt 2026' },
            { initials: 'CA', name: 'Clara Amelia', nim: '21020122200002', nomorAlumni: 'ALM-ARS-2026-001', prodi: 'Arsitektur', angkatan: '2022', lulus: '2026', inputBy: 'Dimas Prasetya', inputDate: '6 Okt 2026' },
            { initials: 'RH', name: 'Rifqi Hidayat', nim: '21050122200001', nomorAlumni: 'ALM-SIP-2026-001', prodi: 'Teknik Sipil', angkatan: '2022', lulus: '2026', inputBy: 'Rina Kusuma', inputDate: '5 Okt 2026' },
            { initials: 'HF', name: 'Hana Fadhilah', nim: '21070121200011', nomorAlumni: 'ALM-PWS-2020-001', prodi: 'Perencanaan Wilayah dan Kota', angkatan: '2021', lulus: '2026', inputBy: 'Dimas Prasetya', inputDate: '30 Sep 2026' },
            { initials: 'BS', name: 'Bayu Saputra', nim: '21080122150002', nomorAlumni: 'ALM-LNG-2025-001', prodi: 'Teknik Lingkungan', angkatan: '2021', lulus: '2025', inputBy: 'Fajar Nugraha', inputDate: '29 Sep 2026' }
        ];

        // State Filter Aktif
        const filterState = {
            search: '',
            prodi: 'Arsitektur',
            angkatan: '2022',
            lulus: '2025',
            dateFrom: '',
            dateTo: ''
        };

        // DOM Elements
        const toggleFilterBtn = document.getElementById('toggleFilterBtn');
        const filterDrawer = document.getElementById('filterDrawer');
        const searchInput = document.getElementById('searchInput');
        const filterProdi = document.getElementById('filterProdi');
        const filterAngkatan = document.getElementById('filterAngkatan');
        const filterLulus = document.getElementById('filterLulus');
        const dateFromBtn = document.getElementById('dateFromBtn');
        const dateFromText = document.getElementById('dateFromText');
        const dateToInput = document.getElementById('dateToInput');
        const calendarPopover = document.getElementById('calendarPopover');
        const calDays = document.querySelectorAll('.cal-day');
        const calClearBtn = document.getElementById('calClearBtn');
        const calTodayBtn = document.getElementById('calTodayBtn');
        const resetAllTopBtn = document.getElementById('resetAllTopBtn');
        const resetSearchBtn = document.getElementById('resetSearchBtn');
        const filterChipsContainer = document.getElementById('filterChipsContainer');

        const emptyStateView = document.getElementById('emptyStateView');
        const tableStateView = document.getElementById('tableStateView');
        const alumniTableBody = document.getElementById('alumniTableBody');
        const resultCount = document.getElementBy