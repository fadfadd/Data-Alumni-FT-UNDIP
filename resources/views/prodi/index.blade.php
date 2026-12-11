@extends('layouts.app')

@section('title', 'Program Studi')
@section('breadcrumb', 'Program Studi')
@section('judul', 'Program Studi')
@section('subjudul', 'Atur daftar studi Fakultas Teknik')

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

/* Sembunyikan header bawaan layouts.app agar diganti header custom
   yang persis dengan gaya halaman Sampah (Judul + Breadcrumb + Subjudul + 2 Tombol Biru + Tombol Emas) */
.page-header,
.content-header,
header.topbar,
.topbar {
    display: none !important;
}

/* Ambient Glow Kanan Atas (dari halaman Sampah) */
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

/* Judul Utama (dari halaman Sampah) */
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

/* Popover Lonceng Notifikasi (dari halaman Sampah) */
.prodi-page .bell-notif-popover {
    background: #FFFFFF;
    border: 1px solid #F1F5F9;
    box-shadow: 0 12px 32px rgba(11, 40, 82, 0.14);
    border-radius: 18px;
}

/* Tombol Tambah Program Studi (Linear Atas 0% #E6BE4F -> Bawah 100% #FFE18E + Bayangan) */
.prodi-page .btn-tambah {
    background: linear-gradient(180deg, #E6BE4F 0%, #FFE18E 100%);
    box-shadow: 0 8px 18px rgba(173, 138, 42, 0.28);
    color: #FFFFFF;
    border: none;
    transition: all 0.2s ease;
}
.prodi-page .btn-tambah:hover {
    transform: translateY(-1px);
    filter: brightness(1.02);
    box-shadow: 0 10px 22px rgba(173, 138, 42, 0.36);
}
.prodi-page .btn-tambah .icon-plus-circle {
    background-color: #FFFFFF;
    color: #E6BE4F;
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

/* Input & Select Modal */
.prodi-page .design-input {
    width: 100%;
    background: #FFFFFF;
    border: 1px solid #D5DEE9;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 11.5px;
    font-weight: 400;
    color: #4A5568;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.prodi-page .design-input::placeholder {
    color: #8E9BAE;
    font-weight: 400;
}
.prodi-page .design-input:focus {
    outline: none;
    border-color: #0B2852;
    color: #0B2852;
    box-shadow: 0 0 0 2.5px rgba(11, 40, 82, 0.08);
}
.prodi-page .design-select {
    appearance: none;
    color: #4A5568;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='13' height='13' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.1' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 38px;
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

/* Tombol Utama Modal Hapus */
.prodi-page .btn-modal-danger {
    background: #FDF2F2;
    border: 1.5px solid #F5C2C2;
    color: #D94E4E;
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
    background: #FCE6E6;
    border-color: #ECA8A8;
}
</style>

<div class="prodi-ambient-glow"></div>

<div class="prodi-page relative z-10">

    <!-- HEADER SECTION (Diambil dari Halaman Sampah) -->
    <div class="relative z-20 flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <div class="text-[11.5px] font-normal text-[#989898] mb-1.5">
                Fakultas Teknik &nbsp;&gt;&nbsp; <span class="text-[#DFB848] font-semibold">Program Studi</span>
            </div>
            <h1 class="dashboard-main-title" data-text="Program Studi">Program Studi</h1>
            <p class="text-[12.5px] text-[#989898] mt-1 font-normal m-0">
                Atur daftar studi Fakultas Teknik
            </p>
        </div>

        <div class="flex flex-col items-end justify-between gap-4 relative">
            <!-- Baris 1: 2 Button Biru di Atas (Lonceng Notifikasi & Avatar User ke Profil) -->
            <div class="flex items-center gap-3.5 relative">
                <button id="bellNotifBtn" type="button" class="relative p-1 bg-transparent border-0 hover:opacity-85 transition cursor-pointer" aria-label="Notifikasi">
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
                    <div id="bellNotifProdiCount" class="text-[11.5px] text-[#8E96A4] mt-1 font-normal">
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
                <a href="{{ $profilUrl }}" title="Profil Akun" aria-label="Profil Akun" class="w-9 h-9 rounded-full overflow-hidden bg-gradient-to-b from-[#09244B] to-[#16457C] text-white font-semibold text-xs shadow-sm flex items-center justify-center no-underline hover:opacity-90 transition cursor-pointer">
                    {{ $initials ?: 'Y' }}
                </a>
            </div>

            <!-- Baris 2: Tombol Tambah Program Studi (Sejajar Subjudul) -->
            <div class="flex items-center">
                <button id="openAddModalBtn" type="button" class="btn-tambah rounded-full px-5 py-2 text-[11.5px] font-semibold text-white flex items-center gap-2.5 cursor-pointer">
                    <span class="icon-plus-circle w-[18px] h-[18px] rounded-full flex items-center justify-center font-extrabold text-[13px] leading-none">+</span>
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
                        <p class="text-[10px] text-[#A0AAB8] mt-1.5 font-normal m-0">3-4 huruf, contoh SIP, ARS, MNS.</p>
                    </div>
                    <div>
                        <label for="addJenjangProdi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                            Jenjang <span class="text-[#E11D48]">*</span>
                        </label>
                        <select id="addJenjangProdi" class="design-input design-select cursor-pointer">
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                            <option value="D4">D4</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="addNamaProdi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Nama program Studi <span class="text-[#E11D48]">*</span>
                    </label>
                    <input id="addNamaProdi" type="text" required placeholder="Teknik Sipil" class="design-input">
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
                        <p class="text-[10px] text-[#A0AAB8] mt-1.5 font-normal m-0">3-4 huruf, contoh SIP, ARS, MNS.</p>
                    </div>
                    <div>
                        <label for="editJenjangProdi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                            Jenjang <span class="text-[#E11D48]">*</span>
                        </label>
                        <select id="editJenjangProdi" class="design-input design-select cursor-pointer">
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                            <option value="D4">D4</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="editNamaProdi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Nama program Studi <span class="text-[#E11D48]">*</span>
                    </label>
                    <input id="editNamaProdi" type="text" required placeholder="Teknik Sipil" class="design-input">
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

            <form id="deleteProdiForm">
                <input type="hidden" id="deleteProdiIndex">

                <div>
                    <label for="deleteReasonInput" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Alasan penghapusan <span class="text-[#E11D48]">*</span>
                    </label>
                    <textarea id="deleteReasonInput" rows="3" required placeholder="Tuliskan alasan penghapusan..." class="design-input resize-none"></textarea>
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
    window.PRODI_URL = {
        alumni: "{{ Route::has('alumni.index') ? route('alumni.index') : '#' }}"
    };

    // Popover Lonceng Notifikasi (dari halaman Sampah)
    const bellNotifBtn = document.getElementById('bellNotifBtn');
    const bellNotifPopover = document.getElementById('bellNotifPopover');
    const bellNotifProdiCount = document.getElementById('bellNotifProdiCount');

    if (bellNotifBtn && bellNotifPopover) {
        bellNotifBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            bellNotifPopover.classList.toggle('hidden');
        });
        bellNotifPopover.addEventListener('click', (e) => e.stopPropagation());

        document.addEventListener('click', () => {
            if (!bellNotifPopover.classList.contains('hidden')) {
                bellNotifPopover.classList.add('hidden');
            }
        });
    }

    // Data Program Studi Awal
    let prodiList = Array.from({ length: 8 }, () => ({
        code: 'PWS',
        name: 'Perencanaan Wilayah dan Kota',
        jenjang: 'S1',
        subCode: 'SIP',
        totalAlumni: 4,
        lulusanTahunIni: 1,
        kelengkapan: '100%',
        kaprodi: 'Dr. Ir. Yulianto, M.T'
    }));

    const gridContainer = document.getElementById('prodiGrid');

    function renderProdiGrid() {
        if (bellNotifProdiCount) {
            bellNotifProdiCount.textContent = `${prodiList.length} program studi aktif terdaftar`;
        }

        gridContainer.innerHTML = prodiList.map((item, idx) => `
            <article class="prodi-card p-5 flex flex-col justify-between">
                <!-- Header Card -->
                <div class="flex items-start justify-between gap-2.5">
                    <div class="flex items-start gap-3">
                        <div class="pws-badge w-10 h-10 flex items-center justify-center font-bold text-[11px] shrink-0">
                            ${item.code}
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-[12.5px] font-bold text-[#0B2852] leading-snug m-0">
                                ${item.name}
                            </h3>
                            <div class="text-[10px] text-[#989898] font-medium mt-0.5">
                                ${item.jenjang} · ${item.subCode || item.code}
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
                    <span class="text-[#989898] truncate pr-2">Kaprodi: ${item.kaprodi || '-'}</span>
                    <a href="${window.PRODI_URL && window.PRODI_URL.alumni ? window.PRODI_URL.alumni : '#'}" class="font-bold text-[#0B2852] no-underline hover:underline shrink-0">Lihat alumni</a>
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
        showModal(addProdiBackdrop);
    });

    [closeAddXBtn, cancelAddModalBtn].forEach(btn => {
        btn.addEventListener('click', () => hideModal(addProdiBackdrop));
    });

    addProdiBackdrop.addEventListener('click', (e) => {
        if (e.target === addProdiBackdrop) hideModal(addProdiBackdrop);
    });

    addProdiForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const kode = document.getElementById('addKodeProdi').value.trim().toUpperCase();
        const jenjang = document.getElementById('addJenjangProdi').value;
        const nama = document.getElementById('addNamaProdi').value.trim();
        const kaprodi = document.getElementById('addKaprodi').value.trim();

        if (!kode || !nama) return;

        prodiList.unshift({
            code: kode,
            name: nama,
            jenjang: jenjang,
            subCode: kode,
            totalAlumni: 0,
            lulusanTahunIni: 0,
            kelengkapan: '100%',
            kaprodi: kaprodi || 'Dr. Ir. Nama, M.T.'
        });

        renderProdiGrid();
        hideModal(addProdiBackdrop);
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
        document.getElementById('editJenjangProdi').value = item.jenjang;
        document.getElementById('editNamaProdi').value = item.name;
        document.getElementById('editKaprodi').value = item.kaprodi;

        showModal(editProdiBackdrop);
    };

    [closeEditXBtn, cancelEditModalBtn].forEach(btn => {
        btn.addEventListener('click', () => hideModal(editProdiBackdrop));
    });

    editProdiBackdrop.addEventListener('click', (e) => {
        if (e.target === editProdiBackdrop) hideModal(editProdiBackdrop);
    });

    editProdiForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const idx = parseInt(document.getElementById('editProdiIndex').value, 10);
        const kode = document.getElementById('editKodeProdi').value.trim().toUpperCase();
        const jenjang = document.getElementById('editJenjangProdi').value;
        const nama = document.getElementById('editNamaProdi').value.trim();
        const kaprodi = document.getElementById('editKaprodi').value.trim();

        if (isNaN(idx) || !prodiList[idx]) return;

        prodiList[idx] = {
            ...prodiList[idx],
            code: kode,
            jenjang: jenjang,
            subCode: kode,
            name: nama,
            kaprodi: kaprodi
        };

        renderProdiGrid();
        hideModal(editProdiBackdrop);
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

        showModal(deleteProdiBackdrop);
    };

    [closeDeleteXBtn, cancelDeleteModalBtn].forEach(btn => {
        btn.addEventListener('click', () => hideModal(deleteProdiBackdrop));
    });

    deleteProdiBackdrop.addEventListener('click', (e) => {
        if (e.target === deleteProdiBackdrop) hideModal(deleteProdiBackdrop);
    });

    deleteProdiForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const idx = parseInt(document.getElementById('deleteProdiIndex').value, 10);
        const reason = document.getElementById('deleteReasonInput').value.trim();

        if (!reason) return;

        if (!isNaN(idx) && prodiList[idx]) {
            prodiList.splice(idx, 1);
            renderProdiGrid();
        }
        hideModal(deleteProdiBackdrop);
    });
</script>
@endsection