@extends('admin.layouts.app')
@section('css')
    {{-- CSS Tambahan --}}
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Tambah Data {{ $title }}</h5>
            <div class="card">
                <div class="card-header bg-primary text-white">Form Input Absensi Manual</div>
                <div class="card-body">
                    <form action="{{ route('admin-absensi.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            {{-- Pilih Siswa --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Siswa</label>
                                <select class="form-select" name="siswa_id" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach ($siswas as $siswa)
                                        <option value="{{ $siswa->id }}">
                                            {{ $siswa->user->name }} - {{ $siswa->kelas->nama_kelas }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Tanggal --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="date" class="form-control" name="tanggal" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>

                        <div class="row">
                            {{-- Status Kehadiran --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" id="statusSelect" required>
                                    <option value="Hadir">Hadir</option>
                                    <option value="Izin">Izin</option>
                                    <option value="Sakit">Sakit</option>
                                    <option value="Terlambat">Terlambat</option>
                                    <option value="Alpa">Alpa</option>
                                </select>
                            </div>

                            {{-- Jam Masuk --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Jam Masuk</label>
                                <input type="time" class="form-control" name="jam_masuk" value="07:00">
                            </div>

                            {{-- Jam Pulang --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Jam Pulang</label>
                                <input type="time" class="form-control" name="jam_pulang">
                            </div>
                        </div>

                        {{-- Keterangan --}}
                        <div class="mb-3">
                            <label class="form-label">Keterangan (Opsional)</label>
                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Contoh: Sakit Demam / Izin Acara Keluarga"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Data</button>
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