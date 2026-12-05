@extends('layouts.app')

@section('title', 'Sampah')
@section('breadcrumb', 'Sampah')
@section('judul', 'Sampah')
@section('subjudul', 'Data yang dihapus masih dapat dipulihkan. Penghapusan permanen hanya dapat dilakukan oleh Superadmin')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/sampah.css') }}">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config = { corePlugins: { preflight: false } };</script>

<div class="sampah-page">

    <!-- TOMBOL ATAS: simulasi peran + 2 tombol utama -->
    <div class="flex items-center justify-end gap-3.5 mb-6">
        <button id="roleTogglePill" type="button" title="Simulasi peran (sementara). Hapus saat sudah tersambung ke login/backend." class="px-3 py-1.5 rounded-lg bg-white/90 border border-[#E8EDF3] text-[10.5px] font-semibold text-[#0B2852] shadow-sm hover:bg-slate-50 transition flex items-center gap-1.5 cursor-pointer">
            <span id="roleDot" class="w-2 h-2 rounded-full bg-[#0B2852]"></span>
            <span id="roleToggleLabel">Mode: Super Admin</span>
        </button>

                    <button id="restoreAllBtn" type="button" class="btn-pulihkan-semua px-5 py-2.5 text-[12px] font-semibold flex items-center gap-2.5 cursor-pointer">
                        <svg class="w-4 h-4 text-[#E6BE4F] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 14L4 9l5-5"/>
                            <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/>
                        </svg>
                        <span>Pulihkan Semua</span>
                    </button>

                    <button id="emptyTrashBtn" type="button" class="btn-kosongkan-sampah px-5 py-2.5 text-[12px] font-semibold flex items-center gap-2.5 cursor-pointer">
                        <svg id="emptyTrashIcon" class="w-4 h-4 text-[#E6BE4F] shrink-0" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M9.2 3.5H14.8L16.3 5.5H20.5V8H3.5V5.5H7.7L9.2 3.5ZM5.5 9.5H18.5V19C18.5 20.38 17.38 21.5 16 21.5H8C6.62 21.5 5.5 20.38 5.5 19V9.5ZM8.8 12.2V18.5H10.7V12.2H8.8ZM13.3 12.2V18.5H15.2V12.2H13.3Z"/>
                        </svg>
                        <span>Kosongkan Sampah</span>
                    </button>
    </div>

        <!-- BANNER PEMBERITAHUAN KHUSUS ADMIN UNIVERSITAS -->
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
                    <input id="searchTrashInput" type="text" placeholder="Cari nama data yang dihapus..." class="search-input-gold w-full pl-11 pr-4 py-2.5 text-[12px] text-[#0B2852] placeholder-[#989898] bg-white border-0 rounded-lg transition">
                </div>

                <!-- DROPDOWN FILTER TANGGAL -->
                <div id="customDateDropdown" class="relative w-[196px] select-none">
                    <button id="dateDropdownTriggerBtn" type="button" aria-haspopup="listbox" aria-expanded="false" class="search-input-gold w-full bg-white rounded-lg px-3.5 py-2.5 text-[12px] font-medium text-[#0B2852] flex items-center justify-between gap-2 transition hover:bg-slate-50 cursor-pointer">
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
                        <button type="button" data-date-mode="newest" class="date-dropdown-option w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg text-[11.5px] font-semibold text-[#0B2852] bg-[#EDF4FC] transition cursor-pointer">
                            <span>Tanggal Terbaru</span>
                            <svg class="date-check-icon w-3.5 h-3.5 text-[#16477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                        <button type="button" data-date-mode="oldest" class="date-dropdown-option w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                            <span>Tanggal Terlama</span>
                            <svg class="date-check-icon hidden w-3.5 h-3.5 text-[#16477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>

                        <div class="my-1.5 border-t border-[#E8EDF3]"></div>

                        <!-- Opsi Filter Tanggal Spesifik -->
                        <button type="button" id="openCustomDatePickerBtn" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 transition cursor-pointer">
                            <span class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-[#0B2852]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                <span>Filter Tanggal</span>
                            </span>
                            <svg id="customDateCheckIcon" class="hidden w-3.5 h-3.5 text-[#16477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>

                        <!-- Sub-panel Pilih Tanggal Spesifik -->
                        <div id="customDateInputPanel" class="hidden mt-1.5 p-2.5 bg-[#F8FAFC] rounded-lg border border-[#E8EDF3] space-y-2">
                            <label class="block text-[10px] font-semibold text-[#64748B]">Pilih tanggal dihapus:</label>
                            <input id="specificDateInput" type="date" class="w-full px-2.5 py-1.5 text-[11px] text-[#0B2852] bg-white border border-[#CBD5E1] rounded-md focus:outline-none focus:border-[#0B2852]">
                            <div class="flex items-center justify-between gap-2 pt-1">
                                <button type="button" id="resetSpecificDateBtn" class="text-[10.5px] font-medium text-[#64748B] hover:text-[#0B2852] cursor-pointer">Reset</button>
                                <button type="button" id="applySpecificDateBtn" class="px-3 py-1 rounded-md bg-[#0B2852] text-white text-[10.5px] font-semibold hover:bg-[#16477F] transition cursor-pointer">Terapkan</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CUSTOM DROPDOWN JENIS DATA -->
                <div id="customTypeDropdown" class="relative w-[176px] select-none">
                    <button id="dropdownTriggerBtn" type="button" aria-haspopup="listbox" aria-expanded="false" class="search-input-gold w-full bg-white rounded-lg px-4 py-2.5 text-[12px] font-medium text-[#0B2852] flex items-center justify-between gap-2 transition hover:bg-slate-50 cursor-pointer">
                        <span id="dropdownSelectedLabel">Semua Jenis</span>
                        <svg id="dropdownChevron" class="w-4 h-4 text-[#0B2852] transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Menu Popover -->
                    <div id="dropdownMenuList" role="listbox" class="custom-dropdown-menu hidden absolute right-0 top-[calc(100%+8px)] w-full p-1.5 z-40">
                        <button type="button" data-value="Semua" class="dropdown-option w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg text-[11.5px] font-semibold text-[#0B2852] bg-[#EDF4FC] transition cursor-pointer">
                            <span>Semua Jenis</span>
                            <svg class="check-icon w-3.5 h-3.5 text-[#16477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                        <button type="button" data-value="Alumni" class="dropdown-option w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                            <span>Alumni</span>
                            <svg class="check-icon hidden w-3.5 h-3.5 text-[#16477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                        <button type="button" data-value="Program Studi" class="dropdown-option w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                            <span>Program Studi</span>
                            <svg class="check-icon hidden w-3.5 h-3.5 text-[#16477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- KOTAK TIPIS DAFTAR SAMPAH -->
        <section id="trashListContainer" class="relative z-10 content-box mb-5">
            <!-- Item & Footer terpadu akan dirender melalui JavaScript -->
        </section>

        <!-- PAGINATION BAR (Kiri: Info | Tengah: Nomor Halaman | Kanan Paling Bawah: Dropdown Pilihan Jumlah Data per Halaman) -->
        <section id="paginationBar" class="relative z-20 flex flex-wrap items-center justify-between gap-4 px-1 mb-8 select-none">
            <!-- Kiri: Info jumlah data -->
            <div id="paginationInfoText" class="text-[11.5px] font-normal text-[#989898]">
                Menampilkan 1–10 dari 24 data
            </div>

            <!-- Tengah: Tombol nomor halaman -->
            <div id="paginationControls" class="flex items-center gap-1.5">
                <!-- Dirender dinamis oleh JavaScript -->
            </div>

            <!-- Kanan Paling Bawah: Pilihan Jumlah Data per Halaman (Default: 10 data per halaman, dapat disesuaikan) -->
            <div id="perPageDropdownWrapper" class="relative select-none">
                <button id="perPageTriggerBtn" type="button" aria-haspopup="listbox" aria-expanded="false" class="bg-white border border-[#E8EDF3] hover:border-[#CBD5E1] rounded-lg px-3.5 py-2 text-[11.5px] font-semibold text-[#0B2852] shadow-xs flex items-center gap-2.5 transition cursor-pointer">
                    <span id="perPageSelectedLabel">10 data per halaman</span>
                    <svg id="perPageChevron" class="w-3.5 h-3.5 text-[#0B2852] transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <!-- Popover Ke Atas (Drop-up) Pilihan Jumlah Data per Halaman -->
                <div id="perPageMenuList" role="listbox" class="custom-dropdown-menu-up hidden absolute right-0 bottom-[calc(100%+8px)] w-[188px] p-1.5 z-40">
                    <button type="button" data-per-page="5" class="per-page-option w-full flex items-center justify-between px-3.5 py-2 rounded-lg text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 transition cursor-pointer">
                        <span>5 data per halaman</span>
                        <svg class="per-page-check hidden w-3.5 h-3.5 text-[#16477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                    <button type="button" data-per-page="10" class="per-page-option w-full flex items-center justify-between px-3.5 py-2 rounded-lg text-[11.5px] font-semibold text-[#0B2852] bg-[#EDF4FC] mt-1 transition cursor-pointer">
                        <span>10 data per halaman</span>
                        <svg class="per-page-check w-3.5 h-3.5 text-[#16477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                    <button type="button" data-per-page="15" class="per-page-option w-full flex items-center justify-between px-3.5 py-2 rounded-lg text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                        <span>15 data per halaman</span>
                        <svg class="per-page-check hidden w-3.5 h-3.5 text-[#16477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                    <button type="button" data-per-page="20" class="per-page-option w-full flex items-center justify-between px-3.5 py-2 rounded-lg text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                        <span>20 data per halaman</span>
                        <svg class="per-page-check hidden w-3.5 h-3.5 text-[#16477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                    <button type="button" data-per-page="25" class="per-page-option w-full flex items-center justify-between px-3.5 py-2 rounded-lg text-[11.5px] font-medium text-[#0B2852] hover:bg-slate-100 mt-1 transition cursor-pointer">
                        <span>25 data per halaman</span>
                        <svg class="per-page-check hidden w-3.5 h-3.5 text-[#16477F]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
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
</div>

{{--
    BACKEND (nanti): aktifkan blok ini saat frontend sudah beres.
    <script>
        window.SAMPAH_ITEMS = @json($items);
        window.SAMPAH_URL = {
            pulihkan: "{{ route('sampah.pulihkan') }}",
            pulihkanSemua: "{{ route('sampah.pulihkan-semua') }}",
            hapus: "{{ route('sampah.hapus') }}",
            kosongkan: "{{ route('sampah.kosongkan') }}"
        };
    </script>
--}}
<script src="{{ asset('js/sampah.js') }}"></script>
@endsection