@extends('layouts.app')

@section('title', 'Detail Data Alumni')
@section('breadcrumb', 'Data Alumni / Detail Alumni')
@section('judul', 'Detail Alumni')
@section('subjudul', 'Informasi lengkap profil dan riwayat data akademik alumni Fakultas Teknik.')

@section('page-actions')
    <a href="{{ route('alumni.index') }}" class="btn btn-outline">
        Kembali
    </a>
    <a href="{{ route('alumni.edit', $alumni->id) }}" class="btn btn-primary">
        Edit Data
    </a>
@endsection

@section('content')

<div class="alumni-page">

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
    .detail-grid {
        grid-template-columns: 1fr;
    }
}
@endsection