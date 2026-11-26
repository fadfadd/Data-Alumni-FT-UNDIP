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
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sampah.css') }}">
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

        <!-- POP-UP ACTION BAR DI ATAS TABEL -->
        <section id="selectionActionBar" class="hidden relative z-10 selection-action-bar px-5 py-3 mb-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="text-[11.5px] font-semibold text-[#0B2852]">
                    <span id="selectedCountText">1</span> data terpilih
                </span>
                <button id="clearSelectionBtn" type="button" class="text-[10.5px] font-medium text-[#989898] hover:text-[#0B2852] underline cursor-pointer">
                    Batal pilih
                </button>
            </div>

            <!-- Tombol Pulihkan & Hapus Permanen -->
            <div class="flex items-center gap-2.5">
                <button id="bulkRestoreBtn" type="button" class="btn-action-restore px-3.5 py-2 text-[11px] font-semibold flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-white shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 14L4 9l5-5"/>
                        <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/>
                    </svg>
                    <span>Pulihkan</span>
                </button>
                <button id="bulkPermanentDeleteBtn" type="button" class="btn-action-delete px-3.5 py-2 text-[11px] font-semibold flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                    <span>Hapus Permanen</span>
                </button>
            </div>
        </section>

        <!-- DAFTAR ITEM SAMPAH -->
        <section id="trashListContainer" class="relative z-10 content-box mb-6">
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

    <!-- MODAL KONFIRMASI HAPUS PERMANEN -->
    <div id="confirmDeleteModal" class="hidden fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4">
        <div class="modal-card bg-white rounded-2xl max-w-[400px] w-full p-6 shadow-2xl border border-[#DCE8F8]">
            <div class="w-11 h-11 rounded-full bg-[#FEE2E2] text-[#B91C1C] flex items-center justify-center mb-4">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <h3 class="text-[15px] font-bold text-[#0B2852]">Hapus Permanen Data?</h3>
            <p id="confirmDeleteMessage" class="text-[11.5px] text-[#64748B] mt-1.5 leading-relaxed">
                Tindakan ini tidak dapat dibatalkan. Data yang dipilih akan dihapus secara permanen dari sistem.
            </p>
            <div class="flex items-center justify-end gap-2.5 mt-6">
                <button id="cancelModalBtn" type="button" class="px-4 py-2 rounded-xl border border-slate-200 text-[11px] font-semibold text-[#0F172A] hover:bg-slate-50 transition cursor-pointer">
                    Batal
                </button>
                <button id="confirmModalDeleteBtn" type="button" class="px-4 py-2 rounded-xl bg-[#A80509] hover:bg-[#920408] text-white text-[11px] font-semibold transition cursor-pointer">
                    Ya, Hapus Permanen
                </button>
            </div>
        </div>
    </div>

    <!-- Custom JavaScript -->
    <script src="{{ asset('js/sampah.js') }}"></script>
</body>
</html>