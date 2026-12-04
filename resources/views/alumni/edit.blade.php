@extends('layouts.alumni')

@section('title', 'Edit Data Alumni')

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
                <span>Edit Alumni</span>
            </div>

            <div class="page-header">
                <div>
                    <h1 class="title-sticker">
                        <span class="title-stroke" aria-hidden="true">Edit Alumni</span>
                        <span class="title-fill">Edit Alumni</span>
                    </h1>
                    <p>
                        Perbarui informasi data diri alumni Fakultas Teknik dengan benar.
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
            </div>
        </div>
    </div>

    {{-- KARTU FORM EDIT --}}
    <div class="form-card-container">
        <form action="{{ route('alumni.update', $alumni->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label>NIM <span>*</span></label>
                    <input type="text" name="nim" value="{{ old('nim', $alumni->nim) }}" placeholder="Masukkan NIM" required>
                </div>

                <div class="form-group">
                    <label>Nama lengkap <span>*</span></label>
                    <input type="text" name="nama" value="{{ old('nama', $alumni->nama) }}" placeholder="Nama sesuai ijazah" required>
                </div>

                <div class="form-group">
                    <label>Program studi <span>*</span></label>
                    <input type="text" name="program_studi" value="{{ old('program_studi', $alumni->program_studi) }}" placeholder="Masukkan program studi" required>
                </div>

                <div class="form-group">
                    <label>Angkatan <span>*</span></label>
                    <input type="number" name="angkatan" value="{{ old('angkatan', $alumni->angkatan) }}" placeholder="Contoh: 2020" required>
                </div>

                <div class="form-group">
                    <label>Tahun Masuk</label>
                    <input type="number" name="tahun_masuk" value="{{ old('tahun_masuk', $alumni->tahun_masuk) }}" placeholder="Contoh: 2020">
                </div>

                <div class="form-group">
                    <label>Tahun Lulus</label>
                    <input type="number" name="tahun_lulus" value="{{ old('tahun_lulus', $alumni->tahun_lulus) }}" placeholder="Contoh: 2024">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $alumni->email) }}" placeholder="nama@alumni.undip.ac.id">
                </div>

                <div class="form-group">
                    <label>Nomor telepon</label>
                    <input type="text" name="no_telepon" value="{{ old('no_telepon', $alumni->no_telepon) }}" placeholder="0812-3456-7890">
                </div>

                <div class="form-group full-width">
                    <label>Alamat</label>
                    <textarea name="alamat" placeholder="Jalan, kelurahan, kota">{{ old('alamat', $alumni->alamat) }}</textarea>
                </div>
            </div>

            <div class="modal-footer" style="padding: 16px 24px; border-top: 1px solid #edf0f4; display: flex; justify-content: flex-end; gap: 10px;">
                <a href="{{ route('alumni.index') }}" class="btn btn-cancel">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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

.btn-cancel {
    background: #ffffff;
    border: 1px solid #e1e6ed;
    color: #58687d;
}

.form-card-container {
    background: #ffffff;
    border: 1px solid #e8edf3;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(22, 48, 82, 0.02);
}

.form-grid {
    padding: 24px;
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

.form-group input:focus,
.form-group textarea:focus {
    border-color: #14366b;
    box-shadow: 0 0 0 3px rgba(20, 54, 107, 0.08);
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
    .form-grid {
        grid-template-columns: 1fr;
    }
}
@endsection