@extends('siswa.layouts.app')

@section('content')

{{-- 1. BAGIAN PROFIL --}}
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm bg-purple text-white rounded-3">
            <div class="card-body p-4 text-center">
                <h4 class="fw-light">{{ $sapaan }}</h4>
                <h2 class="fw-bold">{{ $siswa->user->name }}</h2>
                <p class="mb-0 fs-5 opacity-75">
                    {{ $siswa->kelas->nama_kelas }} | NIS: {{ $siswa->nis }}
                </p>
            </div>
        </div>
    </div>
</div>

{{-- 2. ALERT NOTIFIKASI --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- 3. KOTAK UTAMA ABSENSI (LOGIC TOMBOL) --}}
<div class="row justify-content-center mb-5">
    <div class="col-md-8">
        <div class="card border-0 shadow card-hover">
            <div class="card-body p-5 text-center">
                
                {{-- LOGIC TOMBOL BERDASARKAN STATUS --}}
                @if (!$absensiHariIni)
                    {{-- KONDISI: BELUM ABSEN --}}
                    <div class="mb-4 text-primary">
                        <i class="fa-regular fa-clock fa-5x mb-3"></i>
                        <h3>Kamu Belum Absen Hari Ini</h3>
                        <p class="text-muted">Klik tombol di bawah untuk absen masuk.</p>
                    </div>

                    <form action="{{ route('user.absensi.store') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-bold rounded-pill">
                            <i class="fa-solid fa-fingerprint me-2"></i> ABSEN MASUK
                        </button>
                    </form>
                
                @elseif ($absensiHariIni->jam_pulang == null)
                    {{-- KONDISI: SUDAH MASUK, BELUM PULANG --}}
                    <div class="mb-4 text-warning">
                        <i class="fa-solid fa-school fa-5x mb-3"></i>
                        <h3>Selamat Belajar!</h3>
                        <p class="text-muted">
                            Masuk jam: <strong>{{ \Carbon\Carbon::parse($absensiHariIni->jam_masuk)->format('H:i') }}</strong>
                        </p>
                    </div>

                    <form action="{{ route('user.absensi.store') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-warning btn-lg w-100 py-3 fw-bold rounded-pill text-white">
                            <i class="fa-solid fa-person-walking-arrow-right me-2"></i> ABSEN PULANG
                        </button>
                    </form>

                @else
                    {{-- KONDISI: SUDAH SELESAI --}}
                    <div class="text-success py-3">
                        <i class="fa-solid fa-circle-check fa-5x mb-3"></i>
                        <h3>Sampai Jumpa Besok!</h3>
                        <p class="text-muted">Kamu sudah menyelesaikan absensi hari ini.</p>
                        
                        <div class="d-flex justify-content-center gap-4 mt-3">
                            <div class="border rounded p-3">
                                <small class="text-muted d-block">Masuk</small>
                                <strong>{{ \Carbon\Carbon::parse($absensiHariIni->jam_masuk)->format('H:i') }}</strong>
                            </div>
                            <div class="border rounded p-3">
                                <small class="text-muted d-block">Pulang</small>
                                <strong>{{ \Carbon\Carbon::parse($absensiHariIni->jam_pulang)->format('H:i') }}</strong>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>

{{-- 4. RIWAYAT ABSENSI BULAN INI --}}
<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold border-bottom-0 py-3">
                <i class="fa-solid fa-history me-2 text-purple"></i> Riwayat Absensi Bulan Ini
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse ($riwayatBulanIni as $history)
                        <div class="list-group-item p-3 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                {{-- Tanggal Box --}}
                                <div class="bg-purple text-white rounded p-2 text-center me-3" style="min-width: 50px;">
                                    <div class="fw-bold">{{ \Carbon\Carbon::parse($history->tanggal)->format('d') }}</div>
                                    <small style="font-size: 10px;">{{ \Carbon\Carbon::parse($history->tanggal)->format('M') }}</small>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ \Carbon\Carbon::parse($history->tanggal)->translatedFormat('l, d F Y') }}</h6>
                                    <small class="text-muted">
                                        <i class="fa-solid fa-arrow-right-to-bracket text-success"></i> {{ \Carbon\Carbon::parse($history->jam_masuk)->format('H:i') }}
                                        @if($history->jam_pulang)
                                            &bull; <i class="fa-solid fa-arrow-right-from-bracket text-danger"></i> {{ \Carbon\Carbon::parse($history->jam_pulang)->format('H:i') }}
                                        @endif
                                    </small>
                                </div>
                            </div>
                            <span class="badge bg-success rounded-pill">{{ $history->status }}</span>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted">
                            Belum ada riwayat absensi bulan ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection