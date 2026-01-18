{{-- LOGIC DYNAMIC EXTENDS --}}
@php
    $layout = (Auth::user()->role == 'siswa') ? 'siswa.layouts.app' : 'admin.layouts.app';
@endphp

@extends($layout)

@section('content')

{{-- Judul Halaman --}}
<div class="row mb-4">
    <div class="col-12">
        {{-- Logika warna teks: Kalau siswa ungu, kalau admin hitam/primary --}}
        <h3 class="fw-bold {{ Auth::user()->role == 'siswa' ? 'text-purple' : 'text-primary' }}">
            <i class="fa-solid fa-user-gear me-2"></i> Pengaturan Akun
        </h3>
        <p class="text-muted">Kelola informasi profil dan keamanan akun Anda.</p>
    </div>
</div>

{{-- Alert Notifikasi --}}
@if (session('status') === 'success')
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Berhasil!</strong> Profil berhasil diperbarui.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@elseif (session('status') === 'success')
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Berhasil!</strong> Password berhasil diubah.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    
    {{-- KOLOM KIRI: UBAH PASSWORD --}}
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm">
            {{-- Header Card: Ungu buat siswa, Primary buat Admin --}}
            <div class="card-header text-white fw-bold {{ Auth::user()->role == 'siswa' ? 'bg-purple' : 'bg-primary' }}">
                <i class="fa-solid fa-lock me-2"></i> Ganti Password
            </div>
            <div class="card-body p-4">
                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    {{-- Password Lama --}}
                    <div class="mb-3">
                        <label for="current_password" class="form-label text-muted">Password Saat Ini</label>
                        <input type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" 
                            id="current_password" name="current_password" placeholder="Masukkan password lama">
                        @error('current_password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="mb-3">
                        <label for="password" class="form-label text-muted">Password Baru</label>
                        <input type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" 
                            id="password" name="password" placeholder="Minimal 8 karakter">
                        @error('password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label text-muted">Ulangi Password Baru</label>
                        <input type="password" class="form-control" 
                            id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang password baru">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn {{ Auth::user()->role == 'siswa' ? 'btn-purple' : 'btn-primary' }}">
                            Simpan Password Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- KOLOM KANAN: UPDATE PROFIL --}}
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold border-bottom {{ Auth::user()->role == 'siswa' ? 'text-purple' : 'text-primary' }}">
                <i class="fa-solid fa-id-card me-2"></i> Informasi Profil
            </div>
            <div class="card-body p-4">
                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    {{-- Nama --}}
                    <div class="mb-3">
                        <label for="name" class="form-label text-muted">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                            id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label text-muted">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                            id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn {{ Auth::user()->role == 'siswa' ? 'btn-outline-purple' : 'btn-outline-primary' }}">
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

{{-- CSS Tambahan Khusus Halaman Ini (Agar support btn-purple & btn-outline-purple) --}}
@if(Auth::user()->role == 'siswa')
<style>
    .text-purple { color: #8e44ad !important; }
    .bg-purple { background-color: #8e44ad !important; }
    .btn-purple { background-color: #8e44ad; color: white; border: none; }
    .btn-purple:hover { background-color: #7d3c98; color: white; }
    .btn-outline-purple { color: #8e44ad; border-color: #8e44ad; background: transparent; }
    .btn-outline-purple:hover { background-color: #8e44ad; color: white; }
</style>
@endif

@endsection