@extends('layouts.app')

@section('title', 'Edit Data Alumni')
@section('breadcrumb', 'Data Alumni / Edit Alumni')
@section('judul', 'Edit Alumni')
@section('subjudul', 'Perbarui informasi data diri alumni Fakultas Teknik dengan benar.')

@section('page-actions')
    <a href="{{ route('alumni.index') }}" class="btn btn-outline">
        Kembali
    </a>
@endsection

@section('content')

<div class="alumni-page">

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
    .form-grid {
        grid-template-columns: 1fr;
    }
}
@endsection