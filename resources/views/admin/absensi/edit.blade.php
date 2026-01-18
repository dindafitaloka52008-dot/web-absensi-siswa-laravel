@extends('admin.layouts.app')
@section('css')
    {{-- CSS Tambahan --}}
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Ubah Data {{ $title }}</h5>
            <div class="card">
                <div class="card-header bg-warning">Edit Absensi: {{ $absensi->siswa->user->name }}</div>
                <div class="card-body">
                    <form action="{{ route('admin-absensi.update', $absensi->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Siswa</label>
                                <input type="text" class="form-control" value="{{ $absensi->siswa->user->name }}" disabled>
                                <small class="text-muted">Nama siswa tidak dapat diubah dari menu ini.</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="date" class="form-control" name="tanggal" value="{{ $absensi->tanggal }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="Hadir" {{ $absensi->status == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                    <option value="Izin" {{ $absensi->status == 'Izin' ? 'selected' : '' }}>Izin</option>
                                    <option value="Sakit" {{ $absensi->status == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                                    <option value="Terlambat" {{ $absensi->status == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                                    <option value="Alpa" {{ $absensi->status == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Jam Masuk</label>
                                {{-- Parsing jam agar formatnya pas di input type time --}}
                                <input type="time" class="form-control" name="jam_masuk" 
                                    value="{{ $absensi->jam_masuk ? \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i') : '' }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Jam Pulang</label>
                                <input type="time" class="form-control" name="jam_pulang" 
                                    value="{{ $absensi->jam_pulang ? \Carbon\Carbon::parse($absensi->jam_pulang)->format('H:i') : '' }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" name="keterangan" rows="3">{{ $absensi->keterangan }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Data</button>
                        <a href="{{ route('admin-absensi.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    {{-- JS Tambahan --}}
@endsection