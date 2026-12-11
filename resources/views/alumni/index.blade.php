@extends('layouts.alumni')

@section('title', 'Data Alumni')

@section('content')

@php
    $hasActiveFilter = request()->filled('program_studi') ||
                       request()->filled('angkatan') ||
                       request()->filled('tahun_lulus') ||
                       request()->filled('input_dari') ||
                       request()->filled('input_sampai');
@endphp

<div class="alumni-page">

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="alert-success">
            <span>✓ {{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- HEADER UTAMA YANG MENYATUKAN BREADCRUMB, JUDUL, DAN TOMBOL KANAN ATAS --}}
    <div class="page-top-wrapper">
        <div class="header-left-area">
            <div class="breadcrumb">
                <span>Fakultas Teknik</span>
                <span>›</span>
                <span>Data Alumni</span>
            </div>

            <div class="page-header">
                <div>
                    <h1 class="title-sticker">
                        <span class="title-stroke" aria-hidden="true">Data Alumni</span>
                        <span class="title-fill">Data Alumni</span>
                    </h1>
                    <p>
                        Kelola seluruh data alumni Fakultas Teknik. Gunakan pencarian dan filter
                        <br class="desktop-break">
                        untuk menemukan data lebih cepat.
                    </p>
                </div>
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

                <a href="#" class="topbar-avatar" title="Soulverseez (Super Admin)">
                    SO
                </a>
            </div>

            <div class="header-actions">
                <button type="button" class="btn btn-outline">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M10.5 3.75a6 6 0 00-5.98 6.496A5.25 5.25 0 006.75 20.25H18a4.5 4.5 0 002.206-8.423 3.75 3.75 0 00-4.133-4.303A6.001 6.001 0 0010.5 3.75zm2.03 5.47a.75.75 0 00-1.06 0l-3 3a.75.75 0 101.06 1.06l1.72-1.72v4.94a.75.75 0 001.5 0v-4.94l1.72 1.72a.75.75 0 101.06-1.06l-3-3z" clip-rule="evenodd"/></svg>
                    Import
                </button>

                <button type="button" class="btn btn-primary" onclick="openModal()">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Tambah Alumni
                </button>
            </div>
        </div>
    </div>

    {{-- SEARCH AND FILTER CARD --}}
    <form action="{{ route('alumni.index') }}" method="GET" class="filter-card" id="filterForm">
        <div class="filter-top-row">
            <div class="search-box">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#9aa5b3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama atau NIM di seluruh program studi..."
                >
            </div>

            <button type="button"
                    class="btn btn-filter {{ $hasActiveFilter ? 'is-active' : '' }}"
                    id="filterToggleBtn"
                    onclick="toggleFilters()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="6" x2="20" y2="6"></line><line x1="7" y1="12" x2="17" y2="12"></line><line x1="10" y1="18" x2="14" y2="18"></line></svg>
                Filter
            </button>

            <button type="button" class="btn btn-export">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M5.625 1.5H9a3.75 3.75 0 013.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 013.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 01-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875zm6.905 9.97a.75.75 0 00-1.06 0l-3 3a.75.75 0 101.06 1.06l1.72-1.72V18a.75.75 0 001.5 0v-4.19l1.72 1.72a.75.75 0 101.06-1.06l-3-3z" clip-rule="evenodd"/><path d="M14.25 5.25a5.23 5.23 0 00-1.279-3.434 9.768 9.768 0 016.963 6.963A5.23 5.23 0 0016.5 7.5h-1.875a.375.375 0 01-.375-.375V5.25z"/></svg>
                Export
            </button>
        </div>

        <div class="advanced-filter-panel {{ $hasActiveFilter ? 'open' : '' }}" id="advancedFilterPanel">
            <div class="advanced-filter-grid">
                <div class="filter-field">
                    <label>Program studi</label>
                    <select name="program_studi" onchange="this.form.submit()">
                        <option value="">Semua Prodi</option>
                        @foreach($programStudis as $prodi)
                            <option value="{{ $prodi }}" {{ request('program_studi') == $prodi ? 'selected' : '' }}>
                                {{ $prodi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label>Angkatan</label>
                    <select name="angkatan" onchange="this.form.submit()">
                        <option value="">Semua Angkatan</option>
                        @foreach($angkatans as $angkatan)
                            <option value="{{ $angkatan }}" {{ request('angkatan') == $angkatan ? 'selected' : '' }}>
                                {{ $angkatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label>Tahun lulus</label>
                    <select name="tahun_lulus" onchange="this.form.submit()">
                        <option value="">Semua Tahun</option>
                        @foreach($tahunLulusList as $thLulus)
                            <option value="{{ $thLulus }}" {{ request('tahun_lulus') == $thLulus ? 'selected' : '' }}>
                                {{ $thLulus }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label>Input dari</label>
                    <input type="date" name="input_dari" value="{{ request('input_dari') }}" onchange="this.form.submit()">
                </div>

                <div class="filter-field">
                    <label>Sampai</label>
                    <input type="date" name="input_sampai" value="{{ request('input_sampai') }}" onchange="this.form.submit()">
                </div>
            </div>

            <div class="reset-filter-row">
                <a href="{{ route('alumni.index', request()->only('search')) }}" class="reset-all-link">
                    Reset semua filter
                </a>
            </div>

            @if($hasActiveFilter)
                <div class="active-filters-bar">
                    <span class="active-filter-label">Filter aktif:</span>
                    @if(request('program_studi'))
                        <a href="{{ route('alumni.index', request()->except('program_studi')) }}" class="filter-chip">Prodi: {{ request('program_studi') }} <span>×</span></a>
                    @endif
                    @if(request('angkatan'))
                        <a href="{{ route('alumni.index', request()->except('angkatan')) }}" class="filter-chip">Angkatan: {{ request('angkatan') }} <span>×</span></a>
                    @endif
                    @if(request('tahun_lulus'))
                        <a href="{{ route('alumni.index', request()->except('tahun_lulus')) }}" class="filter-chip">Lulus: {{ request('tahun_lulus') }} <span>×</span></a>
                    @endif
                    @if(request('input_dari'))
                        <a href="{{ route('alumni.index', request()->except('input_dari')) }}" class="filter-chip">Dari: {{ request('input_dari') }} <span>×</span></a>
                    @endif
                    @if(request('input_sampai'))
                        <a href="{{ route('alumni.index', request()->except('input_sampai')) }}" class="filter-chip">Sampai: {{ request('input_sampai') }} <span>×</span></a>
                    @endif
                </div>
            @endif
        </div>
    </form>

    {{-- DATA TABLE --}}
    <div class="table-card">
        <div class="table-header">
            <div>Alumni</div>
            <div>Departemen</div>
            <div>Angkatan</div>
            <div>Lulus</div>
            <div>Aksi</div>
        </div>

        @forelse($alumnis as $alumni)
            @php
                $words = preg_split('/\s+/', trim($alumni->nama));
                $initials = strtoupper(
                    substr($words[0] ?? '', 0, 1) .
                    (isset($words[1]) ? substr($words[1], 0, 1) : substr($words[0] ?? '', 1, 1))
                );
            @endphp

            <div class="table-row">
                <div class="alumni-identity">
                    <div class="avatar">{{ $initials }}</div>
                    <div>
                        <strong>{{ $alumni->nama }}</strong>
                        <small>{{ $alumni->nim }}</small>
                    </div>
                </div>

                <div class="department">{{ $alumni->program_studi }}</div>
                <div class="table-value">{{ $alumni->angkatan }}</div>
                <div class="table-value">{{ $alumni->tahun_lulus ?? '-' }}</div>

                <div class="action-buttons">
                    <a href="{{ route('alumni.edit', $alumni->id) }}" class="action-btn edit" title="Edit">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M21.731 2.269a2.625 2.625 0 00-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 000-3.712zM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 00-1.32 2.214l-.8 2.685a.75.75 0 00.933.933l2.685-.8a5.25 5.25 0 002.214-1.32L19.513 8.2z"/></svg>
                    </a>
                    <a href="{{ route('alumni.show', $alumni->id) }}" class="action-btn detail" title="Detail">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 15a3 3 0 100-6 3 3 0 000 6z"/><path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 010-1.113zM17.25 12a5.25 5.25 0 11-10.5 0 5.25 5.25 0 0110.5 0 z" clip-rule="evenodd"/></svg>
                    </a>
                    <form action="{{ route('alumni.destroy', $alumni->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data alumni ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-btn delete" title="Hapus">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 013.878.512.75.75 0 11-.256 1.478l-.209-.035-1.005 13.07a3 3 0 01-2.991 2.77H8.084a3 3 0 01-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 01-.256-1.478A48.567 48.567 0 017.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 013.369 0c1.603.051 2.815 1.387 2.815 2.951zm-6.136-1.452a51.196 51.196 0 013.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 00-6 0v-.113c0-.794.609-1.428 1.364-1.452zm-.355 5.945a.75.75 0 10-1.5.058l.347 9a.75.75 0 101.499-.058l-.346-9zm5.48.058a.75.75 0 10-1.498-.058l-.347 9a.75.75 0 001.5.058l.345-9z" clip-rule="evenodd"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </div>
                <h3>Data alumni tidak ditemukan</h3>
                <p>Coba ubah kata kunci atau hapus beberapa filter yang aktif.</p>
                <a href="{{ route('alumni.index') }}" class="btn btn-outline">
                    Reset pencarian
                </a>
            </div>
        @endforelse

        @if($alumnis->hasPages())
            <div class="pagination-wrapper">
                {{ $alumnis->links() }}
            </div>
        @endif
    </div>

</div>

{{-- MODAL TAMBAH ALUMNI --}}
<div class="modal-overlay" id="addModal">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h2>Tambah data Alumni</h2>
                <p>Nomor alumni dibuat berdasarkan NIM yang didaftarkan.</p>
            </div>
            <button type="button" class="close-modal" onclick="closeModal()">×</button>
        </div>

        <form action="{{ route('alumni.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>NIM <span>*</span></label>
                    <input type="text" name="nim" value="{{ old('nim') }}" placeholder="Masukkan NIM" required>
                </div>

                <div class="form-group">
                    <label>Nama lengkap <span>*</span></label>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama sesuai ijazah" required>
                </div>

                <div class="form-group">
                    <label>Program studi <span>*</span></label>
                    <input type="text" name="program_studi" value="{{ old('program_studi') }}" placeholder="Masukkan program studi" required>
                </div>

                <div class="form-group">
                    <label>Angkatan <span>*</span></label>
                    <input type="number" name="angkatan" value="{{ old('angkatan') }}" placeholder="Contoh: 2020" required>
                </div>

                <div class="form-group">
                    <label>Tahun Masuk</label>
                    <input type="number" name="tahun_masuk" value="{{ old('tahun_masuk') }}" placeholder="Contoh: 2020">
                </div>

                <div class="form-group">
                    <label>Tahun Lulus</label>
                    <input type="number" name="tahun_lulus" value="{{ old('tahun_lulus') }}" placeholder="Contoh: 2024">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@alumni.undip.ac.id">
                </div>

                <div class="form-group">
                    <label>Nomor telepon</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" placeholder="0812-3456-7890">
                </div>

                <div class="form-group full-width">
                    <label>Alamat</label>
                    <textarea name="alamat" placeholder="Jalan, kelurahan, kota">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan data</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('page-css')
.alumni-page {
    width: 100%;
    padding-top: 0;
}

/* CONTAINER TOP HEADER */
.page-top-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 14px;
}

.header-right-area {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 12px;
}

.topbar-actions-inline {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Sembunyikan topbar lama di layout */
.topbar-actions {
    display: none !important;
}

.topbar-bell {
    position: relative;
    background: transparent;
    border: none;
    color: #113468;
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
    background: rgba(17, 52, 104, 0.08);
}

.topbar-bell-dot {
    position: absolute;
    top: 7px;
    right: 8px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #eab308;
    border: 1.5px solid #ffffff;
}

.topbar-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #113468;
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    box-shadow: 0 3px 10px rgba(17, 52, 104, 0.22);
    transition: transform 0.15s ease, background 0.15s ease;
}

.topbar-avatar:hover {
    background: #0a2347;
    transform: translateY(-1px);
}

.alert-success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    padding: 11px 16px;
    border-radius: 8px;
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
    color: #065f46;
    cursor: pointer;
}

.breadcrumb {
    display: flex;
    gap: 8px;
    align-items: center;
    font-size: 12px;
    font-weight: 500;
    color: #8c96a4;
    margin-bottom: 6px;
}

.breadcrumb span:last-child {
    color: #eab308;
    font-weight: 700;
}

.page-header {
    margin-bottom: 0;
}

.title-sticker {
    position: relative;
    display: inline-block;
    font-family: 'Alexandria', sans-serif;
    font-size: 36px;
    font-weight: 800;
    line-height: 1.15;
    margin-bottom: 4px;
}

.title-sticker .title-stroke {
    display: block;
    color: #ffffff;
    -webkit-text-stroke: 13px #ffffff;
    paint-order: stroke fill;
    stroke-linejoin: round;
    stroke-linecap: round;
    filter: drop-shadow(0 3px 6px rgba(15, 39, 71, 0.22));
    user-select: none;
}

.title-sticker .title-fill {
    position: absolute;
    inset: 0;
    display: block;
    background: linear-gradient(180deg, #0b264d 0%, #1d4e8f 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.page-header p {
    font-size: 11.5px;
    line-height: 1.5;
    color: #848f9e;
    font-weight: 400;
}

/* MEMBUAT TOMBOL IMPORT & TAMBAH ALUMNI TURUN PAS DI SEJAJAR KANAN BAWAH */
.header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 14px; /* Menurunkan tombol agar tidak menempel ke atas/sejajar lonceng */
}

.btn {
    border-radius: 7px;
    padding: 9px 14px;
    font-size: 11px;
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

.btn-primary {
    background: #113468;
    color: #ffffff;
    border: 1px solid #113468;
}

.btn-primary:hover {
    background: #0a2347;
}

.btn-outline {
    background: #ffffff;
    border: 1px solid #e1e7ef;
    color: #1f3656;
}

.btn-outline:hover {
    background: #f8fafc;
}

/* FILTER CARD */
.filter-card {
    background: #ffffff;
    border: 1px solid #e8edf3;
    border-radius: 10px;
    padding: 14px 16px;
    margin-bottom: 14px;
    box-shadow: 0 2px 10px rgba(22, 48, 82, 0.02);
}

.filter-top-row {
    display: flex;
    align-items: center;
    gap: 10px;
}

.search-box {
    flex: 1;
    min-width: 140px;
    display: flex;
    align-items: center;
    gap: 9px;
    border: 1px solid #e4e9f0;
    border-radius: 7px;
    padding: 0 12px;
    height: 36px;
    background: #ffffff;
}

.search-box input {
    width: 100%;
    border: none;
    outline: none;
    font-size: 11px;
    color: #243c5b;
}

.search-box input::placeholder {
    color: #a6b0bd;
}

.btn-filter,
.btn-export {
    height: 36px;
    padding: 0 15px;
    background: #ffffff;
    border: 1px solid #e4e9f0;
    color: #293e59;
    font-weight: 600;
}

.btn-filter:hover,
.btn-export:hover {
    background: #f8fafc;
}

.btn-filter.is-active {
    background: #113468;
    border-color: #113468;
    color: #ffffff;
}

.advanced-filter-panel {
    display: none;
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px solid #f0f3f7;
}

.advanced-filter-panel.open {
    display: block;
}

.advanced-filter-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 12px;
}

.filter-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.filter-field label {
    font-size: 9.5px;
    font-weight: 600;
    color: #8894a4;
}

.filter-field select,
.filter-field input[type="date"] {
    height: 34px;
    width: 100%;
    border: 1px solid #e2e8f0;
    border-radius: 7px;
    padding: 0 10px;
    font-size: 10.5px;
    color: #2b415e;
    background: #ffffff;
    outline: none;
    cursor: pointer;
}

.reset-filter-row {
    display: flex;
    justify-content: flex-end;
    margin-top: 8px;
}

.reset-all-link {
    font-size: 10px;
    font-weight: 500;
    color: #64748b;
    text-decoration: none;
}

.reset-all-link:hover {
    color: #113468;
    text-decoration: underline;
}

.active-filters-bar {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #f1f5f9;
}

.active-filter-label {
    font-size: 10px;
    color: #94a3b8;
}

.filter-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #eef4fc;
    color: #1e4b8f;
    border: 1px solid #d4e3f7;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 600;
    text-decoration: none;
}

/* TABLE */
.table-card {
    background: #ffffff;
    border: 1px solid #e8edf3;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(22, 48, 82, 0.02);
}

.table-header,
.table-row {
    display: grid;
    grid-template-columns: 1.8fr 1.2fr 0.7fr 0.85fr 0.65fr;
    align-items: center;
    column-gap: 14px;
    padding: 13px 22px;
}

.table-header {
    background: #fafbfd;
    border-bottom: 1px solid #edf0f5;
    color: #8a96a6;
    font-size: 10.5px;
    font-weight: 600;
}

.table-header div:last-child {
    text-align: center;
}

.table-row {
    min-height: 68px;
    border-bottom: 1px solid #f0f3f7;
    transition: background 0.15s ease;
}

.table-row:hover {
    background: #fafcff;
}

.alumni-identity {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.avatar {
    width: 36px;
    height: 36px;
    min-width: 36px;
    border-radius: 50%;
    background: #e6ecf5;
    color: #3a5b88;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 11px;
    font-weight: 700;
}

.alumni-identity strong {
    display: block;
    font-size: 11.5px;
    font-weight: 700;
    color: #1c3454;
    margin-bottom: 3px;
}

.alumni-identity small {
    display: block;
    font-size: 10px;
    color: #96a1b0;
}

.department,
.table-value {
    font-size: 11px;
    font-weight: 500;
    color: #364c69;
}

.action-buttons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.action-btn {
    border: none;
    background: transparent;
    color: #162b44;
    cursor: pointer;
    text-decoration: none;
    padding: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 4px;
}

.action-btn:hover {
    color: #2563eb;
    background: #eff6ff;
}

.action-btn.delete:hover {
    color: #dc2626;
    background: #fef2f2;
}

.empty-state {
    padding: 70px 20px;
    text-align: center;
}

.empty-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #f1f5f9;
    color: #94a3b8;
    margin: 0 auto 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.empty-state h3 {
    font-size: 13px;
    font-weight: 700;
    color: #1e3554;
    margin-bottom: 5px;
}

.empty-state p {
    font-size: 11px;
    color: #94a3b8;
    margin-bottom: 16px;
}

.pagination-wrapper {
    padding: 14px 22px;
    border-top: 1px solid #edf0f5;
    font-size: 11px;
}

/* MODAL */
.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: rgba(12, 30, 52, 0.35);
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.modal-overlay.show {
    display: flex;
}

.modal-box {
    width: 100%;
    max-width: 680px;
    max-height: 90vh;
    overflow-y: auto;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 20px 50px rgba(15, 37, 65, 0.2);
}

.modal-header {
    padding: 20px 24px 16px;
    border-bottom: 1px solid #edf0f4;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}

.modal-header h2 {
    font-size: 16px;
    font-weight: 700;
    color: #1c3454;
    margin-bottom: 4px;
}

.modal-header p {
    font-size: 10.5px;
    color: #8c96a4;
}

.close-modal {
    background: transparent;
    border: none;
    font-size: 22px;
    color: #9da5af;
    cursor: pointer;
}

.form-grid {
    padding: 20px 24px;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group label {
    font-size: 11px;
    font-weight: 600;
    color: #334862;
}

.form-group label span {
    color: #dc5555;
}

.form-group input,
.form-group textarea {
    width: 100%;
    height: 38px;
    padding: 0 12px;
    border: 1px solid #dfe5ed;
    border-radius: 7px;
    outline: none;
    font-size: 11px;
    color: #243c5b;
    background: #ffffff;
}

.form-group textarea {
    height: 68px;
    padding: 10px 12px;
    resize: vertical;
}

.full-width {
    grid-column: 1 / -1;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 16px 24px 20px;
    border-top: 1px solid #edf0f4;
}

.btn-cancel {
    background: #ffffff;
    border: 1px solid #e1e6ed;
    color: #58687d;
}

@media(max-width: 1024px) {
    .advanced-filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 850px) {
    .filter-top-row {
        flex-wrap: wrap;
    }
    .search-box {
        flex-basis: 100%;
    }
    .table-card {
        overflow-x: auto;
    }
    .table-header,
    .table-row {
        min-width: 650px;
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
    .advanced-filter-grid,
    .form-grid {
        grid-template-columns: 1fr;
    }
    .full-width {
        grid-column: auto;
    }
    .desktop-break {
        display: none;
    }
}
@endsection

@section('scripts')
<script>
    function openModal() {
        document.getElementById('addModal').classList.add('show');
    }

    function closeModal() {
        document.getElementById('addModal').classList.remove('show');
    }

    function toggleFilters() {
        const panel = document.getElementById('advancedFilterPanel');
        const btn = document.getElementById('filterToggleBtn');
        panel.classList.toggle('open');
        btn.classList.toggle('is-active');
    }

    document.getElementById('addModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });

    @if($errors->any())
        openModal();
    @endif
</script>
@endsection