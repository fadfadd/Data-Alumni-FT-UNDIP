@extends('layouts.app')

@section('title', 'Program Studi')
@section('breadcrumb', 'Program Studi')
@section('judul', 'Program Studi')
@section('subjudul', 'Atur daftar studi Fakultas Teknik')

@section('content')
<link rel="stylesheet" href="{{ asset('css/prodi.css') }}">
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config = { corePlugins: { preflight: false } };</script>

<div class="prodi-page">

    <!-- Tombol tambah -->
    <div class="flex justify-end mb-4">
        <button id="openAddModalBtn" type="button" class="btn-tambah rounded-full px-4 py-2 text-[11.5px] font-semibold text-white flex items-center gap-2 cursor-pointer">
            <span class="w-4 h-4 bg-white rounded-full flex items-center justify-center text-[#E7BE53] font-extrabold text-xs leading-none">+</span>
            <span>Tambah Program Studi</span>
        </button>
    </div>

    <!-- Kartu program studi (3 kolom) -->
    <section id="prodiGrid" class="relative z-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pb-8">
        <!-- Kartu dirender via prodi.js -->
    </section>

    <!-- ========================================================================= -->
    <!-- POP-UP 1: TAMBAH PROGRAM STUDI                                            -->
    <!-- ========================================================================= -->
    <div id="addProdiBackdrop" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#071C3B]/45 p-4">
        <div class="bg-white w-full max-w-[760px] rounded-[20px] shadow-[0_24px_60px_rgba(7,28,59,0.28)] px-8 pt-7 pb-7 relative">
            <!-- Header Modal -->
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-[#0B2852] leading-tight">Tambah Program Studi</h2>
                    <p class="text-[11.5px] text-[#989898] mt-1 font-normal">Kode prodi otomatis dipakai untuk nomor alumni</p>
                </div>
                <button type="button" id="closeAddXBtn" class="text-[#1E293B] hover:text-[#0B2852] p-1 transition cursor-pointer" aria-label="Tutup">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <!-- Form Tambah -->
            <form id="addProdiForm" class="space-y-4">
                <!-- Baris 1: Kode prodi* & Jenjang* -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="addKodeProdi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                            Kode prodi <span class="text-[#E11D48]">*</span>
                        </label>
                        <input id="addKodeProdi" type="text" required minlength="3" maxlength="4" placeholder="SIP" class="design-input uppercase">
                        <p class="text-[10px] text-[#A0AAB8] mt-1.5 font-normal">3-4 huruf, contoh SIP, ARS, MNS.</p>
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

                <!-- Baris 2: Nama program Studi* -->
                <div>
                    <label for="addNamaProdi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Nama program Studi <span class="text-[#E11D48]">*</span>
                    </label>
                    <input id="addNamaProdi" type="text" required placeholder="Teknik Sipil" class="design-input">
                </div>

                <!-- Baris 3: Ketua program studi -->
                <div>
                    <label for="addKaprodi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Ketua program studi
                    </label>
                    <input id="addKaprodi" type="text" placeholder="Dr. Ir. Nama, M.T." class="design-input">
                </div>

                <!-- Footer Tombol -->
                <div class="flex items-center justify-end gap-7 pt-5">
                    <button type="button" id="cancelAddModalBtn" class="text-[11.5px] font-semibold text-[#0B2852] hover:opacity-75 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="btn-modal-navy">
                        <!-- Icon Disket Save -->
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
            <!-- Header Modal -->
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h2 class="text-[20px] font-bold text-[#0B2852] leading-tight">Ubah Program Studi</h2>
                    <p class="text-[11.5px] text-[#989898] mt-1 font-normal">Kode prodi otomatis dipakai untuk nomor alumni</p>
                </div>
                <button type="button" id="closeEditXBtn" class="text-[#1E293B] hover:text-[#0B2852] p-1 transition cursor-pointer" aria-label="Tutup">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <!-- Form Ubah -->
            <form id="editProdiForm" class="space-y-4">
                <input type="hidden" id="editProdiIndex">

                <!-- Baris 1: Kode prodi* & Jenjang* -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="editKodeProdi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                            Kode prodi <span class="text-[#E11D48]">*</span>
                        </label>
                        <input id="editKodeProdi" type="text" required minlength="3" maxlength="4" placeholder="SIP" class="design-input uppercase">
                        <p class="text-[10px] text-[#A0AAB8] mt-1.5 font-normal">3-4 huruf, contoh SIP, ARS, MNS.</p>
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

                <!-- Baris 2: Nama program Studi* -->
                <div>
                    <label for="editNamaProdi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Nama program Studi <span class="text-[#E11D48]">*</span>
                    </label>
                    <input id="editNamaProdi" type="text" required placeholder="Teknik Sipil" class="design-input">
                </div>

                <!-- Baris 3: Ketua program studi -->
                <div>
                    <label for="editKaprodi" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Ketua program studi
                    </label>
                    <input id="editKaprodi" type="text" placeholder="Dr. Ir. Nama, M.T." class="design-input">
                </div>

                <!-- Footer Tombol -->
                <div class="flex items-center justify-end gap-7 pt-5">
                    <button type="button" id="cancelEditModalBtn" class="text-[11.5px] font-semibold text-[#0B2852] hover:opacity-75 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="btn-modal-navy">
                        <!-- Icon Disket Save -->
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
            <!-- Header Modal -->
            <div class="flex items-start justify-between mb-5">
                <div>
                    <h2 class="text-[20px] font-bold text-[#0B2852] leading-tight">Hapus Program Studi</h2>
                    <p class="text-[11.5px] text-[#989898] mt-1 font-normal">
                        Program studi <span id="deleteProdiSubName">Teknik Sipil</span> akan dipindahkan ke Sampah
                    </p>
                </div>
                <button type="button" id="closeDeleteXBtn" class="text-[#1E293B] hover:text-[#0B2852] p-1 transition cursor-pointer" aria-label="Tutup">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <!-- Banner Info Kuning -->
            <div class="bg-[#FFFBEB] border border-[#FDE68A] rounded-[10px] px-4 py-3.5 flex items-start gap-3 mb-5">
                <svg class="w-4 h-4 text-[#9A7418] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    <line x1="10" y1="11" x2="10" y2="17"></line>
                    <line x1="14" y1="11" x2="14" y2="17"></line>
                </svg>
                <div class="text-[11px] text-[#856404] leading-relaxed">
                    <p>1 data akan dipindahkan ke <strong class="font-bold text-[#715203]">Sampah</strong>, bukan dihapus permanen.</p>
                    <p class="mt-0.5">Data masih bisa dipulihkan dan tindakan ini tercatat di Riwayat Aktivitas.</p>
                </div>
            </div>

            <!-- Form Alasan Penghapusan -->
            <form id="deleteProdiForm">
                <input type="hidden" id="deleteProdiIndex">

                <div>
                    <label for="deleteReasonInput" class="block text-[11.5px] font-semibold text-[#0B2852] mb-1.5">
                        Alasan penghapusan <span class="text-[#E11D48]">*</span>
                    </label>
                    <textarea id="deleteReasonInput" rows="3" required placeholder="Tuliskan alasan penghapusan..." class="design-input resize-none"></textarea>
                    <p class="text-[10px] text-[#A0AAB8] mt-1.5 font-normal">Contoh: data duplikat, salah input, alumni mengajukan penghapusan.</p>
                </div>

                <!-- Footer Tombol -->
                <div class="flex items-center justify-end gap-7 pt-6">
                    <button type="button" id="cancelDeleteModalBtn" class="text-[11.5px] font-semibold text-[#0B2852] hover:opacity-75 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="confirmDeleteBtn" class="btn-modal-danger">
                        <!-- Icon Trash -->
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
</script>
<script src="{{ asset('js/prodi.js') }}"></script>
@endsection