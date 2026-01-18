{{-- Sesuaikan extends dengan layout admin kamu --}}
@extends('admin.layouts.app') 

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-light">
                    <h5 class="mb-0 text-light">Pengaturan Jam Masuk Dan Pulang</h5>
                </div>
                <div class="card-body">
                    
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('utility.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jam Masuk (Batas Terlambat)</label>
                            <input type="time" class="form-control" name="jam_masuk" value="{{ $jamMasuk }}">
                            <small class="text-muted">Siswa yang absen setelah jam ini akan dianggap <strong>Terlambat</strong>.</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jam Pulang</label>
                            <input type="time" class="form-control" name="jam_pulang" value="{{ $jamPulang }}">
                            <small class="text-muted">Siswa tidak bisa absen pulang sebelum jam ini.</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection