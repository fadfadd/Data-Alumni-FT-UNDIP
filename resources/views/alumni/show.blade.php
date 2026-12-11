@extends('layouts.alumni')

@section('title', 'Detail Data Alumni')

@section('content')

<div class="alumni-page">

    {{-- HEADER UTAMA: MENYATUKAN BREADCRUMB, JUDUL, DAN TOMBOL KANAN ATAS --}}
    <div class="page-top-wrapper">
        <div class="header-left-area">
            <div class="breadcrumb">
                <span>Fakultas Teknik</span>
                <span>›</span>
                <span>Data Alumni</span>
                <span>›</span>
                <span>Detail Alumni</span>
            </div>

            <div class="page-header">
                <div>
                    <h1 class="title-sticker">
                        <span class="title-stroke" aria-hidden="true">Detail Alumni</span>
                        <span class="title-fill">Detail Alumni</span>
                    </h1>
                    <p>
                        Informasi lengkap profil dan riwayat data akademik alumni Fakultas Teknik.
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
                <a href="{{ route('alumni.index') }}" class="btn btn-outline">
                    Kembali
                </a>
                <a href="{{ route('alumni.edit', $alumni->id) }}" class="btn btn-primary">
                    Edit Data
                </a>
            </div>
        </div>
    </div>

    {{-- KARTU DETAIL PROFIL --}}
    <div class="detail-card">
        @php
            $words = preg_split('/\s+/', trim($alumni->nama));
            $initials = strtoupper(
                substr($words[0] ?? '', 0, 1) .
                (isset($words[1]) ? substr($words[1], 0, 1) : substr($words[0] ?? '', 1, 1))
            );
        @endphp

        <div class="detail-profile-header">
            <div class="detail-avatar">
                {{ $initials }}
            </div>
            <div class="detail-title-info">
                <h2>{{ $alumni->nama }}</h2>
                <p>NIM: <strong>{{ $alumni->nim }}</strong></p>
            </div>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Program Studi</span>
                <span class="detail-value">{{ $alumni->program_studi }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Angkatan</span>
                <span class="detail-value">{{ $alumni->angkatan }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tahun Masuk</span>
                <span class="detail-value">{{ $alumni->tahun_masuk ?? '-' }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tahun Lulus</span>
                <span class="detail-value">{{ $alumni->tahun_lulus ?? '-' }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Email</span>
                <span class="detail-value">{{ $alumni->email ?? '-' }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Nomor Telepon</span>
                <span class="detail-value">{{ $alumni->no_telepon ?? '-' }}</span>
            </div>

            <div class="detail-item full-width">
                <span class="detail-label">Alamat Lengkap</span>
                <span class="detail-value">{{ $alumni->alamat ?? '-' }}</span>
            </div>
        </div>
    </div>

</div>

@endsection

@section('page-css')
.alumni-page {
    width: 100%;
    padding-top: 0;
}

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
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 14px;
}

.btn {
    border-radius: 7px;
    padding: 9px 13px;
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

/* STYLING DETAIL KARTU */
.detail-card {
    background: #ffffff;
    border: 1px solid #e8edf3;
    border-radius: 12px;
    padding: 28px;
    box-shadow: 0 2px 10px rgba(22, 48, 82, 0.02);
}

.detail-profile-header {
    display: flex;
    align-items: center;
    gap: 16px;
    padding-bottom: 22px;
    border-bottom: 1px solid #edf0f4;
    margin-bottom: 22px;
}

.detail-avatar {
    width: 56px;
    height: 56px;
    min-width: 56px;
    border-radius: 50%;
    background: #e6ecf5;
    color: #3a5b88;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 16px;
    font-weight: 700;
}

.detail-title-info h2 {
    font-size: 18px;
    font-weight: 700;
    color: #1c3454;
    margin-bottom: 4px;
}

.detail-title-info p {
    font-size: 11.5px;
    color: #8c96a4;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px 24px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.detail-label {
    font-size: 10px;
    font-weight: 600;
    color: #8a96a6;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.detail-value {
    font-size: 12px;
    font-weight: 600;
    color: #1e3554;
}

.full-width {
    grid-column: 1 / -1;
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
    .detail-grid {
        grid-template-columns: 1fr;
    }
}
@endsection