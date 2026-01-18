@extends('admin.layouts.app')

@section('css')
{{-- CSS Tambahan --}}
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-header bg-white fw-bold">Filter Laporan</div>
    <div class="card-body">
        <form action="{{ route('laporan.index') }}" method="GET">
            <div class="row g-3">
                {{-- Tanggal Mulai --}}
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" class="form-control" name="start_date" 
                        value="{{ request('start_date') }}">
                </div>

                {{-- Tanggal Sampai --}}
                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" class="form-control" name="end_date" 
                        value="{{ request('end_date') }}">
                </div>

                {{-- Filter Kelas --}}
                <div class="col-md-3">
                    <label class="form-label">Kelas</label>
                    <select class="form-select" name="kelas_id">
                        <option value="">-- Semua Kelas --</option>
                        @foreach ($kelas as $kls)
                            <option value="{{ $kls->id }}" {{ request('kelas_id') == $kls->id ? 'selected' : '' }}>
                                {{ $kls->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Cari Nama --}}
                <div class="col-md-3">
                    <label class="form-label">Nama Siswa</label>
                    <input type="text" class="form-control" name="search" 
                        placeholder="Cari nama..." value="{{ request('search') }}">
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Tampilkan Data
                    </button>
                    
                    {{-- Tombol Reset --}}
                    <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Reset</a>
                    
                    {{-- TOMBOL PRINT: Membawa semua parameter filter ke route print --}}
                    <a href="{{ route('laporan.print', request()->all()) }}" target="_blank" class="btn btn-danger ms-auto">
                        <i class="bi bi-printer"></i> Cetak PDF / Print
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($absensi as $key => $row)
                        <tr>
                            {{-- Penomoran Pagination --}}
                            <td>{{ $absensi->firstItem() + $key }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y') }}</td>
                            <td>{{ $row->siswa->user->name ?? '-' }}</td>
                            <td>{{ $row->siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $row->jam_masuk ?? '-' }}</td>
                            <td>{{ $row->jam_pulang ?? '-' }}</td>
                            <td>
                                @if($row->status == 'Hadir') <span class="badge bg-success">Hadir</span>
                                @elseif($row->status == 'Izin') <span class="badge bg-warning text-dark">Izin</span>
                                @elseif($row->status == 'Sakit') <span class="badge bg-info text-dark">Sakit</span>
                                @else <span class="badge bg-danger">Alpa</span>
                                @endif
                            </td>
                            <td>{{ $row->keterangan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Data tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination Links --}}
        <div class="mt-3">
            {{ $absensi->links() }}
        </div>
    </div>
</div>
@endsection
