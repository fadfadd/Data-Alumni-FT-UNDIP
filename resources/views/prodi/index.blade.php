@extends('layouts.app')

@section('title', 'Program Studi')
@section('breadcrumb', '')
@section('judul', '')
@section('subjudul', '')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: { preflight: false },
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Alexandria', 'sans-serif'],
                }
            }
        }
    };
</script>

<style>
/* =========================================================
   Scope khusus halaman Program Studi (.prodi-page)
   ========================================================= */
.prodi-page,
.prodi-page * {
    font-family: 'Alexandria', sans-serif;
    box-sizing: border-box;
}

/* Sembunyikan header bawaan layouts.app */
.page-header,
.content-header,
header.topbar,
.topbar,
.app-topbar,
.main-header,
.app-header,
.header-wrapper,
.app-main > header,
.app-main > .header,
.app-main > div:first-child:not(.prodi-ambient-glow):not(.prodi-page) {
    display: none !important;
}

/* Ambient Glow Kanan Atas */
.prodi-ambient-glow {
    position: fixed;
    top: 0;
    right: 0;
    width: 500px;
    height: 200px;
    background: radial-gradient(ellipse at 95% 0%, rgba(23, 71, 127, 0.35) 0%, rgba(246, 206, 98, 0.45) 45%, rgba(255, 255, 255, 0) 78%);
    pointer-events: none;
    z-index: 1;
}

/* ===== HEADER SECTION: UKURAN DIKUNCI SAMA PERSIS DENGAN HALAMAN SAMPAH ===== */
.prodi-page .prodi-header-wrap {
    position: relative;
    z-index: 20;
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 20px;
}

.prodi-page .prodi-breadcrumb {
    font-size: 11.5px;
    font-weight: 400;
    color: #989898;
    line-height: 1.4;
    margin-bottom: 6px;
}

.prodi-page .prodi-breadcrumb span {
    color: #DFB848;
    font-weight: 600;
}

.prodi-page .dashboard-main-title {
    position: relative;
    font-size: 34px;
    font-weight: 800;
    letter-spacing: -0.01em;
    color: transparent;
    line-height: 1.15;
    display: inline-block;
    user-select: none;
    margin: 0;
}
.prodi-page .dashboard-main-title::before {
    content: attr(data-text);
    position: absolute;
    left: 0;
    top: 0;
    z-index: 1;
    -webkit-text-stroke: 6px #FFFFFF;
    -webkit-text-fill-color: #FFFFFF;
    filter: drop-shadow(0px 2px 5px rgba(11, 40, 82, 0.16));
}
.prodi-page .dashboard-main-title::after {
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

.prodi-page .prodi-subtitle {
    font-size: 12.5px;
    color: #989898;
    margin: 4px 0 0 0;
    font-weight: 400;
    line-height: 1.45;
}

/* Kolom Kanan Header (Lonceng, Avatar, & Tombol Aksi) */
.prodi-page .prodi-header-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    position: relative;
}

.prodi-page .prodi-top-icons {
    display: flex;
    align-items: center;
    gap: 14px;
    position: relative;
}

.prodi-page .prodi-bell-btn {
    position: relative;
    padding: 4px;
    background: transparent;
    border: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: opacity 0.18s ease;
}
.prodi-page .prodi-bell-btn:hover {
    opacity: 0.85;
}

.prodi-page .prodi-avatar-link {
    width: 36px;
    height: 36px;
    border-radius: 9999px;
    overflow: hidden;
    background: linear-gradient(180deg, #09244B 0%, #16457C 100%);
    color: #FFFFFF;
    font-weight: 600;
    font-size: 12px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    cursor: pointer;
    transition: opacity 0.18s ease;
}
.prodi-page .prodi-avatar-link:hover {
    opacity: 0.9;
}

/* Popover Lonceng Notifikasi */
.prodi-page .bell-notif-popover {
    position: absolute;
    top: 44px;
    right: 44px;
    width: 262px;
    padding: 16px 20px;
    z-index: 30;
    background: #FFFFFF;
    border: 1px solid #F1F5F9;
    box-shadow: 0 12px 32px rgba(11, 40, 82, 0.14);
    border-radius: 18px;
}

/* Tombol Tambah Program Studi */
.prodi-page .btn-tambah {
    background: linear-gradient(180deg, #E6BE4F 0%, #FFE18E 100%);
    box-shadow: 0 8px 18px rgba(173, 138, 42, 0.28);
    color: #FFFFFF;
    border: none;
    border-radius: 9999px;
    padding: 8px 18px;
    font-size: 11.5px;
    font-weight: 600;
    line-height: 1.4;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
}
.prodi-page .btn-tambah:hover {
    transform: translateY(-1px);
    filter: brightness(1.02);
    box-shadow: 0 10px 22px rgba(173, 138, 42, 0.36);
}
.prodi-page .btn-tambah .icon-plus-circle {
    width: 17px;
    height: 17px;
    border-radius: 9999px;
    background-color: #FFFFFF;
    color: #E6BE4F;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

/* Kartu Program Studi */
.prodi-page .prodi-card {
    background: #FFFFFF;
    border: 1.5px solid #133B70;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(11, 40, 82, 0.06);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.prodi-page .prodi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(11, 40, 82, 0.11);
}

/* Badge kode PWS */
.prodi-page .pws-badge {
    background: linear-gradient(180deg, #E8F0FC 0%, #D6E4F8 100%);
    color: #11386B;
    border-radius: 10px;
}

/* Kotak statistik dalam kartu */
.prodi-page .prodi-stat-box {
    background: linear-gradient(180deg, #09244B 0%, #16457C 100%);
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(11, 40, 82, 0.14);
}

/* Angka kuning gradasi dalam kartu */
.prodi-page .stat-number-grad {
    font-size: 20px;
    font-weight: 700;
    line-height: 1.1;
    background: linear-gradient(180deg, #FFE48A 0%, #E7BA43 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-block;
}

/* Progress bar emas */
.prodi-page .progress-gold-bar {
    background: linear-gradient(90deg, #E5B942 0%, #F7D774 100%);
}

/* =========================================================
   INPUT & CUSTOM DROPDOWN (PINGGIRAN KUNING SAAT DIPENCET)
   ========================================================= */
.prodi-page .design-input {
    width: 100%;
    background: #FFFFFF;
    border: 1.5px solid #D5DEE9;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 11.5px;
    font-weight: 500;
    color: #0B2852;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.prodi-page .design-input::placeholder {
    color: #8E9BAE;
    font-weight: 400;
}
.prodi-page .design-input:focus {
    outline: none;
    border-color: #E6BE4F;
    color: #0B2852;
    box-shadow: 0 0 0 3px rgba(230, 190, 79, 0.22);
}

/* Custom Dropdown Wrapper */
.prodi-page .custom-dropdown {
    position: relative;
    width: 100%;
}

/* Tombol Trigger Dropdown */
.prodi-page .custom-dropdown-btn {
    width: 100%;
    background: #FFFFFF;
    border: 1.5px solid #D5DEE9;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 11.5px;
    font-weight: 600;
    color: #0B2852;
    display: flex;
    align-items: center;
    justify-content: space-between;
    cursor: pointer;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.prodi-page .custom-dropdown-btn:focus,
.prodi-page .custom-dropdown.is-open .custom-dropdown-btn {
    outline: none;
    border-color: #E6BE4F;
    box-shadow: 0 0 0 3px rgba(230, 190, 79, 0.22);
}

.prodi-page .custom-dropdown-chevron {
    width: 15px;
    height: 15px;
    color: #0B2852;
    transition: transform 0.2s ease;
    flex-shrink: 0;
}
.prodi-page .custom-dropdown.is-open .custom-dropdown-chevron {
    transform: rotate(180deg);
}

/* Popover Menu Dropdown (Desain sesuai gambar referensi) */
.prodi-page .custom-dropdown-menu {
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    width: 100%;
    background: #FFFFFF;
    border: 1px solid #EDF2F7;
    border-radius: 16px;
    padding: 6px;
    box-shadow: 0 12px 32px rgba(11, 40, 82, 0.14);
    z-index: 60;
    display: none;
}
.prodi-page .custom-dropdown.is-open .custom-dropdown-menu {
    display: block;
}

/* Item Pilihan dalam Dropdown */
.prodi-page .custom-dropdown-item {
    width: 100%;
    padding: 10px 14px;
    border-radius: 10px;
    background: transparent;
    border: none;
    font-size: 12px;
    font-weight: 600;
    color: #0B2852;
    display: flex;
    align-items: center;
    justify-content: space-between;
    text-align: left;
    cursor: pointer;
    transition: background-color 0.15s ease;
}
.prodi-page .custom-dropdown-item:hover {
    background-color: #F4F7FB;
}
.prodi-page .custom-dropdown-item.is-selected {
    background-color: #EEF3FA;
    font-weight: 700;
}
.prodi-page .custom-dropdown-item .check-icon {
    width: 15px;
    height: 15px;
    color: #0B2852;
    opacity: 0;
    transition: opacity 0.15s ease;
}
.prodi-page .custom-dropdown-item.is-selected .check-icon {
    opacity: 1;
}

/* Tombol Utama Modal Tambah & Ubah */
.prodi-page .btn-modal-navy {
    background: linear-gradient(180deg, #0D2E5E 0%, #092246 100%);
    border: none;
    box-shadow: 0 2px 6px rgba(11, 40, 82, 0.22);
    color: #FFFFFF;
    font-size: 11.5px;
    font-weight: 600;
    border-radius: 10px;
    padding: 10px 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    transition: all 0.2s ease;
    cursor: pointer;
}
.prodi-page .btn-modal-navy:hover {
    background: linear-gradient(180deg, #133B70 0%, #0B2852 100%);
}

/* Tombol Utama Modal Hapus (Tanpa bayangan) */
.prodi-page .btn-modal-danger {
    background: linear-gradient(180deg, #DF0202 0%, #7E0000 100%);
    border: none;
    box-shadow: none;
    color: #FFFFFF;
    font-size: 11.5px;
    font-weight: 600;
    border-radius: 10px;
    padding: 10px 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    transition: all 0.2s ease;
    cursor: pointer;
}
.prodi-page .btn-modal-danger:hover {
    background: linear-gradient(180deg, #EC0909 0%, #920000 100%);
    box-shadow: none;
}
</style>

<div class="prodi-ambient-glow"></div>

<div class="prodi-page relative z-10">

    <!-- HEADER SECTION -->
    <div class="prodi-header-wrap">
        <div>
            <div class="prodi-breadcrumb">
                Fakultas Teknik &nbsp;&gt;&nbsp; <span>Program Studi</span>
            </div>
            <h1 class="dashboard-main-title" data-text="Program Studi">Program Studi</h1>
            <p class="prodi-subtitle">
                Atur daftar studi Fakultas Teknik
            </p>
        </div>

        <div class="prodi-header-right">
            <!-- Baris 1: Lonceng Notifikasi & Avatar User ke Profil -->
            <div class="prodi-top-icons">
                <button id="bellNotifBtn" type="button" class="prodi-bell-btn" aria-label="Notifikasi">
                    <svg style="width: 21px; height: 22px;" viewBox="0 0 24 25" fill="none">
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

                <div id="bellNotifPopover" class="bell-notif-popover hidden select-none">
                    <div style="font-size: 13px; font-weight: 700; color: #0B2852; line-height: 1.25;">Notifikasi</div>
                    <div id="bellNotifProdiCount" style="font-size: 11.5px; color: #8E96A4; margin-top: 4px; font-weight: 400;">
                        8 program studi aktif terdaftar
                    </div>
                </div>

                @php
                    $userName = Auth::check() ? Auth::user()->name : 'Y';
                    $initials = collect(explode(' ', trim($userName)))
                        ->filter()
                        ->take(2)
                        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                        ->implode('');
                    if (strlen($initials) === 2) {
                        $initials = substr($initials, 0, 1) . strtolower(substr($initials, 1, 1));
                    }
                    $profilUrl = Route::has('profil.index') ? route('profil.index') : (Route::has('profile.edit') ? route('profile.edit') : (Route::has('profile') ? route('profile') : url('/profil')));
                @endphp
                <a href="{{ $profilUrl }}" title="Profil Akun" aria-label="Profil Akun" class="prodi-avatar-link">
                    {{ $initials ?: 'Y' }}
                </a>
            </div>

            <!-- Baris 2: Tombol Tambah Program Studi -->
            <div style="display: flex; align-items: center;">
                <button id="openAddModalBtn" type="button" class="btn-tambah">
                    <span class="icon-plus-circle">
                        <svg width="10" height="10" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                            <line x1="6" y1="2" x2="6" y2="10"></line>
                            <line x1="2" y1="6" x2="10" y2="6"></line>
                        </svg>
                    </span>
                    <span>Tambah Program Studi</span>
                </button>
            </div>
        </div>
    </div>

    <!-- KARTU PROGRAM STUDI (3 KOLOM) -->
    <section id="prodiGrid" class="relative z-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pb-8">
        <!-- Kartu dirender langsung via script inline -->
    </section>

    <!-- ========================================================================= -->
    <!-- POP-UP 1: TAMBAH PROGRAM STUDI                                            -->
    <!-- ========================================================================= -->
    <div id="addProdiBackdrop" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#071C3B]/45 p-4">
        <div class="bg-white w-full max-w-[760px] rounded-[20px] shadow-[0_24px_60px_rgba(7,28,59,0.28)] px-8 pt-7 pb-7 relative">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-[#0B2852] leading-tight m-0">Tambah Program Studi</h2>
                    <p class="text-[11.5px] text-[#989898] mt-1 font-normal m-0">Kode prodi otomatis dipakai untuk nomor alumni</p>
                </div>
                <button type="button" id="closeAddXBtn" class="text-[#1E293B] bg-transparent border-0 hover:text-[#0B2852] p-1 transition cursor-pointer" aria-label="Tutup">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <form id="addProdiForm" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="addKodeProdi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                            Kode prodi <span class="text-[#E11D48]">*</span>
                        </label>
                        <input id="addKodeProdi" type="text" required minlength="3" maxlength="4" placeholder="SIP" class="design-input uppercase">
                        <p class="text-[10px] text-[#A0AAB8] mt-1.5 font-normal m-0">3-4 huruf atau angka, contoh SIP, ARS, SIP2.</p>
                    </div>
                    <div>
                        <label class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                            Jenjang <span class="text-[#E11D48]">*</span>
                        </label>
                        <!-- Custom Dropdown Jenjang (Tambah) -->
                        <div class="custom-dropdown" data-dropdown="addJenjang">
                            <input type="hidden" id="addJenjangProdi" value="S1">
                            <button type="button" class="custom-dropdown-btn" aria-haspopup="listbox" aria-expanded="false">
                                <span class="custom-dropdown-label">S1</span>
                                <svg class="custom-dropdown-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </button>
                            <div class="custom-dropdown-menu" role="listbox">
                                <button type="button" class="custom-dropdown-item is-selected" data-value="S1">
                                    <span>S1</span>
                                    <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </button>
                                <button type="button" class="custom-dropdown-item" data-value="S2">
                                    <span>S2</span>
                                    <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </button>
                                <button type="button" class="custom-dropdown-item" data-value="S3">
                                    <span>S3</span>
                                    <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </button>
                                <button type="button" class="custom-dropdown-item" data-value="D4">
                                    <span>D4</span>
                                    <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="addNamaProdi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Nama program Studi <span class="text-[#E11D48]">*</span>
                    </label>
                    <input id="addNamaProdi" type="text" required placeholder="Teknik Sipil" class="design-input">
                    <p class="text-[10px] text-[#A0AAB8] mt-1.5 font-normal m-0">Jenjang berbeda? Cantumkan jenjang di nama dan beri kode lain, contoh: Teknik Sipil (S2) dengan kode SIP2.</p>
                </div>

                <div>
                    <label for="addKaprodi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Ketua program studi
                    </label>
                    <input id="addKaprodi" type="text" placeholder="Dr. Ir. Nama, M.T." class="design-input">
                </div>

                <div class="flex items-center justify-end gap-7 pt-5">
                    <button type="button" id="cancelAddModalBtn" class="text-[11.5px] font-semibold text-[#0B2852] bg-transparent border-0 hover:opacity-75 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="btn-modal-navy">
                        <svg class="w-4 h-4 stroke-current" viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        <span>Tambah Studi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- POP-UP 2: UBAH PROGRAM STUDI                                              -->
    <!-- ========================================================================= -->
    <div id="editProdiBackdrop" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#071C3B]/45 p-4">
        <div class="bg-white w-full max-w-[760px] rounded-[20px] shadow-[0_24px_60px_rgba(7,28,59,0.28)] px-8 pt-7 pb-7 relative">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-[#0B2852] leading-tight m-0">Ubah Program Studi</h2>
                    <p class="text-[11.5px] text-[#989898] mt-1 font-normal m-0">Kode prodi otomatis dipakai untuk nomor alumni</p>
                </div>
                <button type="button" id="closeEditXBtn" class="text-[#1E293B] bg-transparent border-0 hover:text-[#0B2852] p-1 transition cursor-pointer" aria-label="Tutup">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <form id="editProdiForm" class="space-y-4">
                <input type="hidden" id="editProdiIndex">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="editKodeProdi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                            Kode prodi <span class="text-[#E11D48]">*</span>
                        </label>
                        <input id="editKodeProdi" type="text" required minlength="3" maxlength="4" placeholder="SIP" class="design-input uppercase">
                        <p class="text-[10px] text-[#A0AAB8] mt-1.5 font-normal m-0">3-4 huruf atau angka, contoh SIP, ARS, SIP2.</p>
                    </div>
                    <div>
                        <label class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                            Jenjang <span class="text-[#E11D48]">*</span>
                        </label>
                        <!-- Custom Dropdown Jenjang (Ubah) -->
                        <div class="custom-dropdown" data-dropdown="editJenjang">
                            <input type="hidden" id="editJenjangProdi" value="S1">
                            <button type="button" class="custom-dropdown-btn" aria-haspopup="listbox" aria-expanded="false">
                                <span class="custom-dropdown-label">S1</span>
                                <svg class="custom-dropdown-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </button>
                            <div class="custom-dropdown-menu" role="listbox">
                                <button type="button" class="custom-dropdown-item is-selected" data-value="S1">
                                    <span>S1</span>
                                    <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </button>
                                <button type="button" class="custom-dropdown-item" data-value="S2">
                                    <span>S2</span>
                                    <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </button>
                                <button type="button" class="custom-dropdown-item" data-value="S3">
                                    <span>S3</span>
                                    <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </button>
                                <button type="button" class="custom-dropdown-item" data-value="D4">
                                    <span>D4</span>
                                    <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="editNamaProdi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Nama program Studi <span class="text-[#E11D48]">*</span>
                    </label>
                    <input id="editNamaProdi" type="text" required placeholder="Teknik Sipil" class="design-input">
                    <p class="text-[10px] text-[#A0AAB8] mt-1.5 font-normal m-0">Jenjang berbeda? Cantumkan jenjang di nama dan beri kode lain, contoh: Teknik Sipil (S2) dengan kode SIP2.</p>
                </div>

                <div>
                    <label for="editKaprodi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Ketua program studi
                    </label>
                    <input id="editKaprodi" type="text" placeholder="Dr. Ir. Nama, M.T." class="design-input">
                </div>

                <div class="flex items-center justify-end gap-7 pt-5">
                    <button type="button" id="cancelEditModalBtn" class="text-[11.5px] font-semibold text-[#0B2852] bg-transparent border-0 hover:opacity-75 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="btn-modal-navy">
                        <svg class="w-4 h-4 stroke-current" viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                            <polyline points="7 3 7 8 15 8"></polyline>
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- POP-UP 3: HAPUS PROGRAM STUDI                                             -->
    <!-- ========================================================================= -->
    <div id="deleteProdiBackdrop" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#071C3B]/45 p-4">
        <div class="bg-white w-full max-w-[760px] rounded-[20px] shadow-[0_24px_60px_rgba(7,28,59,0.28)] px-8 pt-7 pb-7 relative">
            <div class="flex items-start justify-between mb-5">
                <div>
                    <h2 class="text-[20px] font-bold text-[#0B2852] leading-tight m-0">Hapus Program Studi</h2>
                    <p class="text-[11.5px] text-[#989898] mt-1 font-normal m-0">
                        Program studi <span id="deleteProdiSubName">Teknik Sipil</span> akan dipindahkan ke Sampah
                    </p>
                </div>
                <button type="button" id="closeDeleteXBtn" class="text-[#1E293B] bg-transparent border-0 hover:text-[#0B2852] p-1 transition cursor-pointer" aria-label="Tutup">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <div class="bg-[#FFFBEB] border border-[#FDE68A] rounded-[10px] px-4 py-3.5 flex items-start gap-3 mb-5">
                <svg class="w-4 h-4 text-[#9A7418] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    <line x1="10" y1="11" x2="10" y2="17"></line>
                    <line x1="14" y1="11" x2="14" y2="17"></line>
                </svg>
                <div class="text-[11px] text-[#856404] leading-relaxed">
                    <p class="m-0">1 data akan dipindahkan ke <strong class="font-bold text-[#715203]">Sampah</strong>, bukan dihapus permanen.</p>
                    <p class="mt-0.5 m-0">Data masih bisa dipulihkan dan tindakan ini tercatat di Riwayat Aktivitas.</p>
                </div>
            </div>

            <form id="deleteProdiForm" novalidate>
                <input type="hidden" id="deleteProdiIndex">

                <div>
                    <label for="deleteReasonInput" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Alasan penghapusan <span class="text-[#E11D48]">*</span>
                    </label>
                    <textarea id="deleteReasonInput" rows="3" required placeholder="Tuliskan alasan penghapusan..." class="design-input resize-none"></textarea>
                    <p id="deleteReasonError" class="hidden text-[11px] font-semibold text-[#E11D48] mt-1.5 m-0">Alasan penghapusan wajib diisi, minimal 8 karakter.</p>
                    <p class="text-[10px] text-[#A0AAB8] mt-1.5 font-normal m-0">Contoh: data duplikat, salah input, alumni mengajukan penghapusan.</p>
                </div>

                <div class="flex items-center justify-end gap-7 pt-6">
                    <button type="button" id="cancelDeleteModalBtn" class="text-[11.5px] font-semibold text-[#0B2852] bg-transparent border-0 hover:opacity-75 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="confirmDeleteBtn" class="btn-modal-danger">
                        <svg class="w-4 h-4 stroke-current" viewBox="0 0 24 24" fill="none" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            <line x1="10" y1="11" x2="10" y2="17"></line>
                            <line x1="14" y1="11" x2="14" y2="17"></line>
                        </svg>
                        <span>Pindahkan ke Sampah</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Sembunyikan header bawaan layouts.app
    (function hideLayoutHeader() {
        const prodiPage = document.querySelector('.prodi-page');
        if (!prodiPage || !prodiPage.parentElement) return;
        Array.from(prodiPage.parentElement.children).forEach(el => {
            if (el !== prodiPage && !el.classList.contains('prodi-ambient-glow')) {
                el.style.display = 'none';
            }
        });
    })();

    window.PRODI_URL = {
        alumni: "{{ Route::has('alumni.index') ? route('alumni.index') : '#' }}",
        store: "{{ route('prodi.store') }}",
        update: "{{ route('prodi.update', ['prodi' => '__ID__']) }}",
        destroy: "{{ route('prodi.destroy', ['prodi' => '__ID__']) }}"
    };
    const CSRF_TOKEN = "{{ csrf_token() }}";

    // Kirim data ke server (Laravel). Kalau gagal, lempar pesan kesalahannya.
    async function kirimProdi(method, url, body) {
        const res = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: body ? JSON.stringify(body) : undefined
        });
        let data = {};
        try { data = await res.json(); } catch (e) {}
        if (!res.ok) {
            const pesan = data.errors
                ? Object.values(data.errors)[0][0]
                : (data.message || 'Terjadi kesalahan di server.');
            throw new Error(pesan);
        }
        return data;
    }

    // Aman dari karakter HTML saat menampilkan teks buatan pengguna
    function esc(teks) {
        return String(teks ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }

    // Tampilkan / bersihkan pesan merah di bawah form
    function tampilkanError(form, pesan) {
        let el = form.querySelector('.prodi-form-error');
        if (!el) {
            el = document.createElement('p');
            el.className = 'prodi-form-error text-[11px] font-semibold text-[#E11D48] mt-3 m-0';
            form.appendChild(el);
        }
        el.textContent = pesan || '';
        el.style.display = pesan ? 'block' : 'none';
    }

    // Popover Lonceng Notifikasi
    const bellNotifBtn = document.getElementById('bellNotifBtn');
    const bellNotifPopover = document.getElementById('bellNotifPopover');
    const bellNotifProdiCount = document.getElementById('bellNotifProdiCount');

    if (bellNotifBtn && bellNotifPopover) {
        bellNotifBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            bellNotifPopover.classList.toggle('hidden');
        });
        bellNotifPopover.addEventListener('click', (e) => e.stopPropagation());
    }

    // =========================================================================
    // CUSTOM DROPDOWN LOGIC
    // =========================================================================
    function setCustomDropdownValue(dropdownKey, value) {
        const wrapper = document.querySelector(`.custom-dropdown[data-dropdown="${dropdownKey}"]`);
        if (!wrapper) return;

        const hiddenInput = wrapper.querySelector('input[type="hidden"]');
        const labelEl = wrapper.querySelector('.custom-dropdown-label');
        const items = wrapper.querySelectorAll('.custom-dropdown-item');

        if (hiddenInput) hiddenInput.value = value;
        if (labelEl) labelEl.textContent = value;

        items.forEach(item => {
            if (item.dataset.value === value) {
                item.classList.add('is-selected');
            } else {
                item.classList.remove('is-selected');
            }
        });
    }

    function closeAllCustomDropdowns(exceptWrapper = null) {
        document.querySelectorAll('.custom-dropdown.is-open').forEach(dd => {
            if (dd !== exceptWrapper) {
                dd.classList.remove('is-open');
                const btn = dd.querySelector('.custom-dropdown-btn');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    document.querySelectorAll('.custom-dropdown').forEach(wrapper => {
        const triggerBtn = wrapper.querySelector('.custom-dropdown-btn');
        const items = wrapper.querySelectorAll('.custom-dropdown-item');
        const dropdownKey = wrapper.dataset.dropdown;

        triggerBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isCurrentlyOpen = wrapper.classList.contains('is-open');
            closeAllCustomDropdowns(wrapper);

            if (isCurrentlyOpen) {
                wrapper.classList.remove('is-open');
                triggerBtn.setAttribute('aria-expanded', 'false');
            } else {
                wrapper.classList.add('is-open');
                triggerBtn.setAttribute('aria-expanded', 'true');
            }
        });

        items.forEach(item => {
            item.addEventListener('click', (e) => {
                e.stopPropagation();
                const val = item.dataset.value;
                setCustomDropdownValue(dropdownKey, val);
                wrapper.classList.remove('is-open');
                triggerBtn.setAttribute('aria-expanded', 'false');
            });
        });
    });

    document.addEventListener('click', () => {
        closeAllCustomDropdowns();
        if (bellNotifPopover && !bellNotifPopover.classList.contains('hidden')) {
            bellNotifPopover.classList.add('hidden');
        }
    });

    // Data Program Studi (dari database)
    let prodiList = @json($items);

    const gridContainer = document.getElementById('prodiGrid');

    function renderProdiGrid() {
        if (bellNotifProdiCount) {
            bellNotifProdiCount.textContent = `${prodiList.length} program studi aktif terdaftar`;
        }

        // Tampilan kosong kalau belum ada program studi
        if (prodiList.length === 0) {
            gridContainer.innerHTML = `
                <div class="col-span-full min-h-[290px] flex flex-col items-center justify-center text-center p-10" style="background:#FFFFFF; border:1px solid #E8EDF3; border-radius:12px; box-shadow:0 2px 8px rgba(11,40,82,0.03);">
                    <div class="w-16 h-16 rounded-full bg-[#F4F7FB] flex items-center justify-center text-[#0B2852] mb-4">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5v14z"></path>
                            <path d="M8 7h8M8 11h6"></path>
                        </svg>
                    </div>
                    <h2 class="text-[14.5px] font-semibold text-[#000000] m-0">Belum ada program studi</h2>
                    <p class="text-[11.5px] font-normal text-[#989898] mt-1.5 leading-relaxed max-w-[330px] m-0">
                        Silahkan tambahkan program studi terlebih dahulu untuk melanjutkan pengelolaan data
                    </p>
                </div>`;
            return;
        }

        gridContainer.innerHTML = prodiList.map((item, idx) => `
            <article class="prodi-card p-5 flex flex-col justify-between">
                <!-- Header Card -->
                <div class="flex items-start justify-between gap-2.5">
                    <div class="flex items-start gap-3">
                        <div class="pws-badge w-10 h-10 flex items-center justify-center font-bold text-[11px] shrink-0">
                            ${esc(item.code)}
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-[12.5px] font-bold text-[#0B2852] leading-snug m-0">
                                ${esc(item.name)}
                            </h3>
                            <div class="text-[10px] text-[#989898] font-medium mt-0.5">
                                ${esc(item.jenjang)} · ${esc(item.subCode || item.code)}
                            </div>
                        </div>
                    </div>

                    <!-- Edit & Delete Icons -->
                    <div class="flex items-center gap-1.5 text-[#989898] shrink-0 pt-0.5">
                        <button type="button" onclick="openEditModal(${idx})" class="p-1 bg-transparent border-0 hover:text-[#0B2852] transition cursor-pointer" title="Ubah Program Studi">
                            <svg class="w-3.5 h-3.5 stroke-current" fill="none" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                            </svg>
                        </button>
                        <button type="button" onclick="openDeleteModal(${idx})" class="p-1 bg-transparent border-0 hover:text-red-500 transition cursor-pointer" title="Hapus Program Studi">
                            <svg class="w-3.5 h-3.5 stroke-current" fill="none" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Middle Stat Boxes -->
                <div class="grid grid-cols-2 gap-2.5 my-3.5">
                    <div class="prodi-stat-box px-3.5 py-2.5">
                        <div class="text-[9px] text-white/85 font-normal">Total alumni</div>
                        <div class="stat-number-grad mt-1">${item.totalAlumni}</div>
                    </div>
                    <div class="prodi-stat-box px-3.5 py-2.5">
                        <div class="text-[9px] text-white/85 font-normal">Lulusan tahun ini</div>
                        <div class="stat-number-grad mt-1">${item.lulusanTahunIni}</div>
                    </div>
                </div>

                <!-- Progress Kelengkapan -->
                <div>
                    <div class="flex items-center justify-between text-[9.5px] mb-1.5">
                        <span class="text-[#989898]">Rata-rata kelengkapan</span>
                        <span class="font-bold text-[#0B2852]">${item.kelengkapan}</span>
                    </div>
                    <div class="w-full h-1.5 bg-[#EDF2F7] rounded-full overflow-hidden">
                        <div class="progress-gold-bar h-full rounded-full" style="width: ${item.kelengkapan};"></div>
                    </div>
                </div>

                <!-- Footer Card -->
                <div class="flex items-center justify-between pt-3 mt-3 border-t border-[#F1F5F9] text-[9.5px]">
                    <span class="text-[#989898] truncate pr-2">Kaprodi: ${esc(item.kaprodi) || '-'}</span>
                    <a href="${esc(item.alumniUrl || (window.PRODI_URL && window.PRODI_URL.alumni) || '#')}" class="font-bold text-[#0B2852] no-underline hover:underline shrink-0">Lihat alumni</a>
                </div>
            </article>
        `).join('');
    }

    renderProdiGrid();

    // =========================================================================
    // HELPER MODAL
    // =========================================================================
    function showModal(backdropEl) {
        backdropEl.classList.remove('hidden');
        backdropEl.classList.add('flex');
    }

    function hideModal(backdropEl) {
        closeAllCustomDropdowns();
        backdropEl.classList.add('hidden');
        backdropEl.classList.remove('flex');
    }

    // =========================================================================
    // POP-UP 1: TAMBAH PROGRAM STUDI
    // =========================================================================
    const addProdiBackdrop = document.getElementById('addProdiBackdrop');
    const openAddModalBtn = document.getElementById('openAddModalBtn');
    const closeAddXBtn = document.getElementById('closeAddXBtn');
    const cancelAddModalBtn = document.getElementById('cancelAddModalBtn');
    const addProdiForm = document.getElementById('addProdiForm');

    openAddModalBtn.addEventListener('click', () => {
        addProdiForm.reset();
        setCustomDropdownValue('addJenjang', 'S1');
        tampilkanError(addProdiForm, '');
        showModal(addProdiBackdrop);
    });

    [closeAddXBtn, cancelAddModalBtn].forEach(btn => {
        btn.addEventListener('click', () => hideModal(addProdiBackdrop));
    });

    addProdiBackdrop.addEventListener('click', (e) => {
        if (e.target === addProdiBackdrop) hideModal(addProdiBackdrop);
    });

    addProdiForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const kode = document.getElementById('addKodeProdi').value.trim().toUpperCase();
        const jenjang = document.getElementById('addJenjangProdi').value;
        const nama = document.getElementById('addNamaProdi').value.trim();
        const kaprodi = document.getElementById('addKaprodi').value.trim();

        if (!kode || !nama) return;

        const tombol = addProdiForm.querySelector('button[type="submit"]');
        tombol.disabled = true;
        tampilkanError(addProdiForm, '');
        try {
            const data = await kirimProdi('POST', window.PRODI_URL.store, { kode, jenjang, nama, kaprodi });
            prodiList = data.items;
            renderProdiGrid();
            hideModal(addProdiBackdrop);
        } catch (err) {
            tampilkanError(addProdiForm, err.message);
        } finally {
            tombol.disabled = false;
        }
    });

    // =========================================================================
    // POP-UP 2: UBAH PROGRAM STUDI
    // =========================================================================
    const editProdiBackdrop = document.getElementById('editProdiBackdrop');
    const closeEditXBtn = document.getElementById('closeEditXBtn');
    const cancelEditModalBtn = document.getElementById('cancelEditModalBtn');
    const editProdiForm = document.getElementById('editProdiForm');

    window.openEditModal = function(index) {
        const item = prodiList[index];
        if (!item) return;

        document.getElementById('editProdiIndex').value = index;
        document.getElementById('editKodeProdi').value = item.code;
        setCustomDropdownValue('editJenjang', item.jenjang || 'S1');
        document.getElementById('editNamaProdi').value = item.name;
        document.getElementById('editKaprodi').value = item.kaprodi || '';

        tampilkanError(editProdiForm, '');
        showModal(editProdiBackdrop);
    };

    [closeEditXBtn, cancelEditModalBtn].forEach(btn => {
        btn.addEventListener('click', () => hideModal(editProdiBackdrop));
    });

    editProdiBackdrop.addEventListener('click', (e) => {
        if (e.target === editProdiBackdrop) hideModal(editProdiBackdrop);
    });

    editProdiForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const idx = parseInt(document.getElementById('editProdiIndex').value, 10);
        const kode = document.getElementById('editKodeProdi').value.trim().toUpperCase();
        const jenjang = document.getElementById('editJenjangProdi').value;
        const nama = document.getElementById('editNamaProdi').value.trim();
        const kaprodi = document.getElementById('editKaprodi').value.trim();

        if (isNaN(idx) || !prodiList[idx]) return;

        const tombol = editProdiForm.querySelector('button[type="submit"]');
        tombol.disabled = true;
        tampilkanError(editProdiForm, '');
        try {
            const url = window.PRODI_URL.update.replace('__ID__', prodiList[idx].id);
            const data = await kirimProdi('PUT', url, { kode, jenjang, nama, kaprodi });
            prodiList = data.items;
            renderProdiGrid();
            hideModal(editProdiBackdrop);
        } catch (err) {
            tampilkanError(editProdiForm, err.message);
        } finally {
            tombol.disabled = false;
        }
    });

    // =========================================================================
    // POP-UP 3: HAPUS PROGRAM STUDI
    // =========================================================================
    const deleteProdiBackdrop = document.getElementById('deleteProdiBackdrop');
    const closeDeleteXBtn = document.getElementById('closeDeleteXBtn');
    const cancelDeleteModalBtn = document.getElementById('cancelDeleteModalBtn');
    const deleteProdiForm = document.getElementById('deleteProdiForm');

    window.openDeleteModal = function(index) {
        const item = prodiList[index];
        if (!item) return;

        document.getElementById('deleteProdiIndex').value = index;
        document.getElementById('deleteProdiSubName').textContent = item.name;
        document.getElementById('deleteReasonInput').value = '';
        tampilkanErrorAlasan(false);

        showModal(deleteProdiBackdrop);
    };

    [closeDeleteXBtn, cancelDeleteModalBtn].forEach(btn => {
        btn.addEventListener('click', () => hideModal(deleteProdiBackdrop));
    });

    deleteProdiBackdrop.addEventListener('click', (e) => {
        if (e.target === deleteProdiBackdrop) hideModal(deleteProdiBackdrop);
    });

    // Alasan penghapusan: minimal 8 karakter
    const MIN_ALASAN = 8;
    const deleteReasonInput = document.getElementById('deleteReasonInput');
    const deleteReasonError = document.getElementById('deleteReasonError');

    function tampilkanErrorAlasan(tampil) {
        deleteReasonError.classList.toggle('hidden', !tampil);
        deleteReasonInput.style.borderColor = tampil ? '#E11D48' : '';
    }

    // Pesan merah hilang begitu alasan sudah cukup panjang
    deleteReasonInput.addEventListener('input', () => {
        if (deleteReasonInput.value.trim().length >= MIN_ALASAN) tampilkanErrorAlasan(false);
    });

    deleteProdiForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const idx = parseInt(document.getElementById('deleteProdiIndex').value, 10);
        const reason = deleteReasonInput.value.trim();

        if (reason.length < MIN_ALASAN) {
            tampilkanErrorAlasan(true);
            return;
        }
        tampilkanErrorAlasan(false);

        if (isNaN(idx) || !prodiList[idx]) return;

        const tombol = document.getElementById('confirmDeleteBtn');
        tombol.disabled = true;
        tampilkanError(deleteProdiForm, '');
        try {
            const url = window.PRODI_URL.destroy.replace('__ID__', prodiList[idx].id);
            const data = await kirimProdi('DELETE', url, { alasan: reason });
            prodiList = data.items;
            renderProdiGrid();
            hideModal(deleteProdiBackdrop);
        } catch (err) {
            tampilkanError(deleteProdiForm, err.message);
        } finally {
            tombol.disabled = false;
        }
    });
</script>
@endsection