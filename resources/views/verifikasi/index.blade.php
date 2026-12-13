@extends('layouts.alumni')

@section('title', 'Verifikasi Data Masuk')

@section('content')

@php
    $currentUser = auth()->user();
    $userInitials = $currentUser && method_exists($currentUser, 'initials') ? $currentUser->initials() : 'AU';
    $userTitle = $currentUser ? ($currentUser->name ?? 'Admin') : 'Admin Utama (Super Admin)';
@endphp

<div class="verifikasi-page">
    <div class="verifikasi-ambient-glow" aria-hidden="true"></div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="alert-success">
            <span>✓ {{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- HEADER UTAMA: MENYATUKAN BREADCRUMB, JUDUL, DAN TOMBOL KANAN ATAS --}}
    <div class="page-top-wrapper">
        <div class="header-left-area">
            <div class="breadcrumb">
                <span>Fakultas Teknik</span>
                <span class="crumb-sep">&gt;</span>
                <span>Verifikasi Data Masuk</span>
            </div>

            <div class="page-header">
                <h1 class="title-sticker">
                    <span class="title-stroke" aria-hidden="true">Verifikasi Data Masuk</span>
                    <span class="title-fill">Verifikasi Data Masuk</span>
                </h1>
                <p>
                    Data hasil import harus diverifikasi. Data berstatus diterima otomatis
                    <br class="desktop-break">
                    masuk ke Data Alumni dan tercatat di Riwayat Aktifitas
                </p>
            </div>
        </div>

        {{-- TOMBOL AKSI & LONCENG/PROFIL DI KANAN ATAS (SEJAJAR RATA) --}}
        <div class="header-right-area">
            <div class="topbar-actions-inline">
                <button type="button" class="topbar-bell" title="Notifikasi">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.25 9a6.75 6.75 0 0113.5 0v.75c0 2.123.8 4.057 2.118 5.52a.75.75 0 01-.297 1.206c-1.544.57-3.16.99-4.831 1.243a3.75 3.75 0 11-7.48 0 24.585 24.585 0 01-4.831-1.244.75.75 0 01-.298-1.205A8.217 8.217 0 005.25 9.75V9zm4.502 8.9a2.25 2.25 0 104.496 0 25.057 25.057 0 01-4.496 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="topbar-bell-dot"></span>
                </button>

                <a href="{{ \Illuminate\Support\Facades\Route::has('profil') ? route('profil') : '#' }}" class="topbar-avatar" title="{{ $userTitle }}">
                    {{ $userInitials }}
                </a>
            </div>

            <div class="header-actions">
                <button type="button" class="btn btn-doc" onclick="openImportModal('Excel')">
                    <span class="doc-badge excel">X</span>
                    Excel
                </button>

                <button type="button" class="btn btn-doc" onclick="openImportModal('Word')">
                    <span class="doc-badge word">W</span>
                    Word
                </button>

                <button type="button" class="btn btn-doc" onclick="openImportModal('PDF')">
                    <span class="doc-badge pdf">A</span>
                    PDF
                </button>

                <button type="button" class="btn btn-primary" onclick="openImportModal('Data')">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M10.5 3.75a6 6 0 00-5.98 6.496A5.25 5.25 0 006.75 20.25H18a4.5 4.5 0 002.206-8.423 3.75 3.75 0 00-4.133-4.303A6.001 6.001 0 0010.5 3.75zm2.03 5.47a.75.75 0 00-1.06 0l-3 3a.75.75 0 101.06 1.06l1.72-1.72v4.94a.75.75 0 001.5 0v-4.94l1.72 1.72a.75.75 0 101.06-1.06l-3-3z" clip-rule="evenodd"/></svg>
                    Import Data
                </button>
            </div>
        </div>
    </div>

    {{-- 4 KARTU STATISTIK --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon-circle amber">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12.75 6a.75.75 0 00-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 000-1.5h-3.75V6z" clip-rule="evenodd"/></svg>
            </div>
            <div class="stat-info">
                <span>MENUNGGU</span>
                <strong>{{ $countMenunggu }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-circle green">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd"/></svg>
            </div>
            <div class="stat-info">
                <span>DITERIMA</span>
                <strong>{{ $countDiterima }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-circle red">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm-1.72 6.97a.75.75 0 10-1.06 1.06L10.94 12l-1.72 1.72a.75.75 0 101.06 1.06L12 13.06l1.72 1.72a.75.75 0 101.06-1.06L13.06 12l1.72-1.72a.75.75 0 10-1.06-1.06L12 10.94l-1.72-1.72z" clip-rule="evenodd"/></svg>
            </div>
            <div class="stat-info">
                <span>DITOLAK</span>
                <strong>{{ $countDitolak }}</strong>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-circle blue">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0016.5 9h-1.875a1.875 1.875 0 01-1.875-1.875V5.25A3.75 3.75 0 009 1.5H5.625z"/><path d="M12.971 1.816A5.23 5.23 0 0114.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 013.434 1.279 9.768 9.768 0 00-6.963-6.963z"/></svg>
            </div>
            <div class="stat-info">
                <span>TOTAL ANTREAN</span>
                <strong>{{ $totalAntrean }}</strong>
            </div>
        </div>
    </div>

    {{-- MAIN PANEL: FILTER BAR & TABEL VERIFIKASI --}}
    <div class="verifikasi-card">
        <div class="verifikasi-toolbar">
            <div class="status-tabs">
                <a href="{{ route('verifikasi.index', array_merge(request()->except('page'), ['status' => 'menunggu'])) }}"
                   class="status-tab {{ $status === 'menunggu' ? 'active' : '' }}">
                    Menunggu
                </a>
                <a href="{{ route('verifikasi.index', array_merge(request()->except('page'), ['status' => 'diterima'])) }}"
                   class="status-tab {{ $status === 'diterima' ? 'active' : '' }}">
                    Diterima
                </a>
                <a href="{{ route('verifikasi.index', array_merge(request()->except('page'), ['status' => 'ditolak'])) }}"
                   class="status-tab {{ $status === 'ditolak' ? 'active' : '' }}">
                    Ditolak
                </a>
                <a href="{{ route('verifikasi.index', array_merge(request()->except('page'), ['status' => 'semua'])) }}"
                   class="status-tab {{ $status === 'semua' ? 'active' : '' }}">
                    Semua
                </a>
            </div>

            <div class="toolbar-right-group">
                <form action="{{ route('verifikasi.index') }}" method="GET" class="date-filter-group">
                    <input type="hidden" name="status" value="{{ $status }}">

                    <div class="inline-date">
                        <span>Dari</span>
                        <input type="date" name="dari" value="{{ request('dari') }}" onchange="this.form.submit()">
                    </div>

                    <div class="inline-date">
                        <span>Sampai</span>
                        <input type="date" name="sampai" value="{{ request('sampai') }}" onchange="this.form.submit()">
                    </div>
                </form>

                <button type="button" class="btn-error-report" onclick="openErrorModal()">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0016.5 9h-1.875a1.875 1.875 0 01-1.875-1.875V5.25A3.75 3.75 0 009 1.5H5.625zM12 13.5a.75.75 0 01.75.75v2.25a.75.75 0 01-1.5 0v-2.25A.75.75 0 0112 13.5zm0 5.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd"/></svg>
                    Laporan error
                </button>
            </div>
        </div>

        <div class="v-table-header">
            <div>Nama Alumni</div>
            <div>Program Studi</div>
            <div>Tahun lulus</div>
            <div>Sumber</div>
            <div>Masuk</div>
            <div>Status</div>
            <div>Aksi</div>
        </div>

        @forelse($verifikasis as $item)
            @php
                $isDuplicate = false;
                $duplicateName = '';

                if ($item->status === 'menunggu') {
                    $existingAlumni = \App\Models\Alumni::where('nim', trim((string) $item->nim))->first();
                    if ($existingAlumni !== null) {
                        $isDuplicate = true;
                        $duplicateName = $existingAlumni->nama;
                    }
                }
            @endphp

            <div class="v-table-row">
                <div class="v-alumni-col">
                    <strong>{{ $item->nama }}</strong>
                    <small>{{ $item->nim }}</small>
                    @if($item->status === 'menunggu' && $isDuplicate)
                        <div class="duplicate-warning">
                            NIM sudah terdaftar atas nama {{ $duplicateName }}
                        </div>
                    @endif
                </div>

                <div class="v-text">{{ $item->program_studi }}</div>
                <div class="v-text">{{ $item->tahun_lulus ?? '-' }}</div>
                <div class="v-muted">{{ $item->sumber_file }}</div>
                <div class="v-muted">{{ $item->created_at->format('d M Y') }}</div>

                <div>
                    @if($item->status === 'menunggu')
                        <span class="status-pill menunggu">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12.75 6a.75.75 0 00-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 000-1.5h-3.75V6z" clip-rule="evenodd"/></svg>
                            Menunggu
                        </span>
                    @elseif($item->status === 'diterima')
                        <span class="status-pill diterima">✓ Diterima</span>
                    @else
                        <span class="status-pill ditolak">× Ditolak</span>
                    @endif
                </div>

                <div class="v-actions">
                    @if($item->status === 'menunggu')
                        <form action="{{ route('verifikasi.terima', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-terima">
                                ✓ Terima
                            </button>
                        </form>

                        <form action="{{ route('verifikasi.tolak', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-tolak">
                                × Tolak
                            </button>
                        </form>
                    @else
                        <span class="v-done-label">Selesai</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-state">
                <h3>Tidak ada antrean data</h3>
                <p>Belum ada data hasil import pada status <strong>{{ $status }}</strong>.</p>
            </div>
        @endforelse

        <div class="table-footer-info">
            <span>Menampilkan {{ $verifikasis->count() }} dari {{ $verifikasis->total() }} data verifikasi.</span>

            <div class="footer-right-actions">
                @if($verifikasis->hasPages())
                    <div class="pagination-wrapper-inline">
                        {{ $verifikasis->links() }}
                    </div>
                @endif

                @if($status === 'menunggu' && $countMenunggu > 0)
                    <button type="button" class="btn btn-primary" onclick="openTerimaSemuaModal()">
                        ✓ Terima Semua
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI TERIMA SEMUA --}}
<div class="modal-overlay" id="terimaSemuaModal">
    <div class="modal-box" style="max-width: 440px;">
        <div class="modal-header">
            <div>
                <h2>Konfirmasi Terima Semua</h2>
                <p>Sistem akan memproses semua data berstatus menunggu.</p>
            </div>
            <button type="button" class="close-modal" onclick="closeTerimaSemuaModal()">×</button>
        </div>
        <div style="padding: 20px 24px; font-size: 11.5px; color: #334155; line-height: 1.6;">
            Apakah Anda yakin ingin menerima semua data antrean? <strong>Data dengan NIM ganda/double akan otomatis dilewati</strong> agar tidak terjadi duplikasi data di Data Alumni.
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeTerimaSemuaModal()">Batal</button>
            <form action="{{ route('verifikasi.terimaSemua') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn btn-primary">Ya, Terima Valid</button>
            </form>
        </div>
    </div>
</div>

{{-- MODAL IMPORT DATA --}}
<div class="modal-overlay" id="importModal">
    <div class="modal-box" style="max-width: 460px;">
        <div class="modal-header">
            <div>
                <h2 id="importModalTitle">Import Data Alumni</h2>
                <p>Unggah file hasil rekap alumni untuk masuk ke antrean verifikasi.</p>
            </div>
            <button type="button" class="close-modal" onclick="closeImportModal()">×</button>
        </div>

        <form action="{{ route('verifikasi.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="padding: 20px 24px;">
                <div class="form-group">
                    <label>Pilih File (.xlsx, .csv, .docx, .pdf) <span>*</span></label>
                    <input type="file" name="file_import" required style="padding-top: 8px;">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeImportModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Unggah ke Antrean</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL LAPORAN ERROR --}}
<div class="modal-overlay" id="errorModal">
    <div class="modal-box" style="max-width: 480px;">
        <div class="modal-header">
            <div>
                <h2>Laporan Error Import</h2>
                <p>Ringkasan baris data yang gagal terbaca atau duplikat NIM.</p>
            </div>
            <button type="button" class="close-modal" onclick="closeErrorModal()">×</button>
        </div>
        <div style="padding: 20px 24px; font-size: 11.5px; color: #475569;">
            Tidak ditemukan error format pada file import terbaru.
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="closeErrorModal()">Tutup</button>
        </div>
    </div>
</div>

@endsection

@section('page-css')
.verifikasi-page {
    position: relative;
    width: 100%;
    max-width: 100%;
    min-width: 0;
    padding-top: 0;
    color: #0B2852;
}

.verifikasi-ambient-glow {
    position: fixed;
    top: 0;
    right: 0;
    width: 480px;
    height: 185px;
    background: radial-gradient(
        ellipse at 95% 0%,
        rgba(23, 71, 127, 0.16) 0%,
        rgba(246, 206, 98, 0.22) 45%,
        rgba(255, 255, 255, 0) 78%
    );
    pointer-events: none;
    z-index: 0;
}

.verifikasi-page > *:not(.verifikasi-ambient-glow) {
    position: relative;
    z-index: 1;
}

.page-top-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 24px;
    width: 100%;
    margin-bottom: 18px;
}

.header-left-area {
    flex: 1;
    min-width: 0;
    text-align: left;
}

.header-right-area {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 20px;
    flex-shrink: 0;
}

.topbar-actions-inline {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: -2px;
}

.topbar-actions {
    display: none !important;
}

.topbar-bell {
    position: relative;
    background: transparent;
    border: none;
    color: #0B2852;
    cursor: pointer;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s ease;
}

.topbar-bell:hover {
    background: rgba(11, 40, 82, 0.08);
}

.topbar-bell-dot {
    position: absolute;
    top: 7px;
    right: 8px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #DFB848;
    border: 1.5px solid #ffffff;
}

.topbar-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(180deg, #09244B 0%, #16457C 100%);
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    box-shadow: 0 3px 10px rgba(11, 40, 82, 0.2);
    transition: transform 0.15s ease, opacity 0.15s ease;
}

.topbar-avatar:hover {
    opacity: 0.92;
    transform: translateY(-1px);
}

.alert-success {
    background: #FFFBEB;
    border: 1px solid #F5CA5C;
    color: #0B2852;
    padding: 11px 16px;
    border-radius: 10px;
    font-size: 11.5px;
    font-weight: 500;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.alert-success button {
    background: none;
    border: none;
    font-size: 16px;
    color: #0B2852;
    cursor: pointer;
}

.breadcrumb {
    display: flex;
    gap: 6px;
    align-items: center;
    font-size: 11.5px;
    font-weight: 400;
    color: #989898;
    margin-bottom: 6px;
    text-align: left;
}

.breadcrumb .crumb-sep {
    color: #989898;
    font-weight: 400;
}

.breadcrumb span:last-child {
    color: #DFB848;
    font-weight: 600;
}

.page-header {
    margin-bottom: 0;
    text-align: left;
}

.title-sticker {
    position: relative;
    display: inline-block;
    font-family: 'Alexandria', sans-serif;
    font-size: 34px;
    font-weight: 800;
    letter-spacing: -0.01em;
    line-height: 1.15;
    margin-bottom: 0;
}

.title-sticker .title-stroke {
    display: block;
    color: #ffffff;
    -webkit-text-stroke: 6px #ffffff;
    paint-order: stroke fill;
    stroke-linejoin: round;
    stroke-linecap: round;
    filter: drop-shadow(0 2px 5px rgba(11, 40, 82, 0.16));
    user-select: none;
}

.title-sticker .title-fill {
    position: absolute;
    inset: 0;
    display: block;
    background: linear-gradient(180deg, #1B5294 0%, #082145 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.page-header p {
    font-size: 12.5px;
    line-height: 1.45;
    color: #989898;
    font-weight: 400;
    margin-top: 4px;
    margin-bottom: 0;
    text-align: left;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 0;
}

.btn {
    border-radius: 9px;
    padding: 9px 14px;
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.btn-doc {
    background: #ffffff;
    border: 1px solid #e6edf5;
    color: #0B2852;
    box-shadow: 0 4px 12px rgba(11, 40, 82, 0.05);
}

.btn-doc:hover {
    border-color: #DFB848;
    background: #fffdf6;
}

.doc-badge {
    width: 16px;
    height: 16px;
    border-radius: 4px;
    color: #ffffff;
    font-size: 9px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.doc-badge.excel { background: #166534; }
.doc-badge.word  { background: #1e3a8a; }
.doc-badge.pdf   { background: #0B2852; }

.btn-primary {
    background: linear-gradient(180deg, #09254D 0%, #154278 100%);
    color: #ffffff;
    border: 1px solid #154278;
    box-shadow: 0 6px 16px rgba(11, 40, 82, 0.18);
}

.btn-primary:hover {
    filter: brightness(1.06);
}

.btn-outline {
    background: #ffffff;
    border: 1px solid #e6edf5;
    color: #0B2852;
    box-shadow: 0 4px 12px rgba(11, 40, 82, 0.05);
}

.btn-outline:hover {
    border-color: #DFB848;
    background: #fffdf6;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}

.stat-card {
    background: #ffffff;
    border: 1px solid #F1F5F9;
    border-radius: 16px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 8px 24px rgba(11, 40, 82, 0.06);
}

.stat-icon-circle {
    width: 38px;
    height: 38px;
    min-width: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(0, 0, 0, 0.04);
}

.stat-icon-circle.amber { background: #fef3c7; color: #b45309; }
.stat-icon-circle.green { background: #dcfce7; color: #15803d; }
.stat-icon-circle.red   { background: #fee2e2; color: #b91c1c; }
.stat-icon-circle.blue  { background: #e0e7ff; color: #0B2852; }

.stat-info span {
    display: block;
    font-size: 9.5px;
    font-weight: 700;
    color: #8c98a8;
    letter-spacing: 0.4px;
    margin-bottom: 2px;
}

.stat-info strong {
    display: block;
    font-size: 18px;
    font-weight: 800;
    color: #0B2852;
}

.verifikasi-card {
    background: #ffffff;
    border: 1px solid #F1F5F9;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 8px 26px rgba(11, 40, 82, 0.08);
}

.verifikasi-toolbar {
    padding: 14px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    border-bottom: 1px solid #f0f3f7;
}

.toolbar-right-group {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.status-tabs {
    display: inline-flex;
    align-items: center;
    background: #eef2f7;
    padding: 4px;
    border-radius: 999px;
    gap: 2px;
}

.status-tab {
    padding: 6px 15px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    text-decoration: none;
    transition: all 0.15s ease;
}

.status-tab:hover {
    color: #0B2852;
}

.status-tab.active {
    background: #ffffff;
    color: #0B2852;
    box-shadow: 0 1px 4px rgba(11, 40, 82, 0.08);
}

.date-filter-group {
    display: flex;
    align-items: center;
    gap: 10px;
}

.inline-date {
    display: flex;
    align-items: center;
    gap: 6px;
}

.inline-date span {
    font-size: 10px;
    color: #8c98a8;
    font-weight: 500;
}

.inline-date input[type="date"] {
    height: 34px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 0 8px;
    font-size: 10.5px;
    color: #0B2852;
    outline: none;
}

.btn-error-report {
    height: 34px;
    padding: 0 12px;
    background: #ffffff;
    border: 1px solid #e6edf5;
    border-radius: 8px;
    font-size: 10.5px;
    font-weight: 600;
    color: #0B2852;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
}

.btn-error-report:hover {
    border-color: #DFB848;
    background: #fffdf6;
}

.v-table-header,
.v-table-row {
    display: grid;
    grid-template-columns: 1.5fr 1.1fr 0.75fr 1.35fr 0.85fr 0.95fr 1.25fr;
    align-items: center;
    column-gap: 12px;
    padding: 13px 22px;
}

.v-table-header {
    background: #fafbfd;
    border-bottom: 1px solid #edf0f5;
    color: #8a96a6;
    font-size: 11px;
    font-weight: 600;
}

.v-table-header div:last-child {
    text-align: center;
}

.v-table-row {
    min-height: 68px;
    border-bottom: 1px solid #f0f3f7;
    transition: background 0.15s ease;
}

.v-table-row:hover {
    background: #fffdf6;
}

.v-alumni-col strong {
    display: block;
    font-size: 11.5px;
    font-weight: 700;
    color: #0B2852;
    margin-bottom: 3px;
}

.v-alumni-col small {
    display: block;
    font-size: 10px;
    color: #989898;
}

.duplicate-warning {
    font-size: 9.5px;
    font-weight: 600;
    color: #dc2626;
    margin-top: 3px;
}

.v-text {
    font-size: 11.5px;
    font-weight: 500;
    color: #0B2852;
}

.v-muted {
    font-size: 10.5px;
    color: #94a3b8;
}

.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 600;
}

.status-pill.menunggu {
    background: #FFF8E1;
    color: #92400e;
    border: 1px solid #F5CA5C;
}

.status-pill.diterima {
    background: #dcfce7;
    color: #166534;
}

.status-pill.ditolak {
    background: #fee2e2;
    color: #991b1b;
}

.v-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
}

.v-actions form {
    margin: 0;
}

.btn-terima {
    background: linear-gradient(180deg, #09254D 0%, #154278 100%);
    color: #ffffff;
    border: 1px solid #154278;
    border-radius: 7px;
    padding: 6px 11px;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: filter 0.15s ease;
}

.btn-terima:hover {
    filter: brightness(1.06);
}

.btn-tolak {
    background: #ffffff;
    color: #0B2852;
    border: 1px solid #e2e8f0;
    border-radius: 7px;
    padding: 6px 11px;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
}

.btn-tolak:hover {
    background: #fef2f2;
    border-color: #fecaca;
    color: #dc2626;
}

.v-done-label {
    font-size: 10.5px;
    color: #94a3b8;
    font-weight: 500;
}

.table-footer-info {
    padding: 14px 22px;
    border-top: 1px solid #edf0f5;
    font-size: 11px;
    color: #64748b;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.footer-right-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.pagination-wrapper-inline {
    font-size: 11px;
}

.empty-state {
    padding: 55px 20px;
    text-align: center;
}

.empty-state h3 {
    font-size: 13px;
    color: #0B2852;
    margin-bottom: 5px;
}

.empty-state p {
    font-size: 11px;
    color: #94a3b8;
}

.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: rgba(11, 40, 82, 0.35);
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.modal-overlay.show {
    display: flex;
}

.modal-box {
    width: 100%;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 20px 50px rgba(11, 40, 82, 0.2);
}

.modal-header {
    padding: 18px 24px 14px;
    border-bottom: 1px solid #edf0f4;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.modal-header h2 {
    font-size: 15px;
    font-weight: 700;
    color: #0B2852;
    margin-bottom: 3px;
}

.modal-header p {
    font-size: 10.5px;
    color: #989898;
}

.close-modal {
    background: transparent;
    border: none;
    font-size: 22px;
    color: #9da5af;
    cursor: pointer;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group label {
    font-size: 11px;
    font-weight: 600;
    color: #0B2852;
}

.form-group label span {
    color: #dc5555;
}

.form-group input {
    width: 100%;
    height: 38px;
    padding: 0 12px;
    border: 1px solid #dfe5ed;
    border-radius: 8px;
    font-size: 11px;
    color: #0B2852;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 14px 24px 18px;
    border-top: 1px solid #edf0f4;
}

@media(max-width: 1024px) {
    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .verifikasi-card {
        overflow-x: auto;
    }
    .v-table-header,
    .v-table-row {
        min-width: 780px;
    }
}

@media(max-width: 600px) {
    .page-top-wrapper {
        flex-direction: column;
        align-items: flex-start;
    }
    .header-right-area {
        align-items: flex-start;
        width: 100%;
    }
    .stats-grid {
        grid-template-columns: 1fr;
    }
    .title-sticker {
        font-size: 28px;
    }
    .title-sticker .title-stroke {
        -webkit-text-stroke: 6px #ffffff;
    }
    .desktop-break {
        display: none;
    }
}
@endsection

@section('scripts')
<script>
    function openImportModal(type) {
        document.getElementById('importModalTitle').innerText = 'Import Data Alumni (' + type + ')';
        document.getElementById('importModal').classList.add('show');
    }

    function closeImportModal() {
        document.getElementById('importModal').classList.remove('show');
    }

    function openErrorModal() {
        document.getElementById('errorModal').classList.add('show');
    }

    function closeErrorModal() {
        document.getElementById('errorModal').classList.remove('show');
    }

    function openTerimaSemuaModal() {
        document.getElementById('terimaSemuaModal').classList.add('show');
    }

    function closeTerimaSemuaModal() {
        document.getElementById('terimaSemuaModal').classList.remove('show');
    }
</script>
@endsection