@extends('admin.layouts.app')

@section('content')
<div class="row">
    
    {{-- CARD 1: TOTAL SISWA --}}
    <div class="col-lg-3 col-md-6">
        <div class="card bg-primary-subtle shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-muted fw-semibold">Total Siswa</h6>
                        <h3 class="fw-bold mb-0 text-primary">{{ $total_siswa }}</h3>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="p-3 badge bg-primary rounded-circle">
                            <i class="ti ti-users fs-4"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CARD 2: TOTAL KELAS --}}
    <div class="col-lg-3 col-md-6">
        <div class="card bg-info-subtle shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-muted fw-semibold">Total Kelas</h6>
                        <h3 class="fw-bold mb-0 text-info">{{ $total_kelas }}</h3>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="p-3 badge bg-info rounded-circle">
                            <i class="ti ti-building-arch fs-4"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CARD 3: HADIR HARI INI --}}
    <div class="col-lg-3 col-md-6">
        <div class="card bg-success-subtle shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-muted fw-semibold">Hadir Hari Ini</h6>
                        <h3 class="fw-bold mb-0 text-success">{{ $hadir_hari_ini }}</h3>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="p-3 badge bg-success rounded-circle">
                            <i class="ti ti-check fs-4"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CARD 4: TIDAK HADIR --}}
    <div class="col-lg-3 col-md-6">
        <div class="card bg-warning-subtle shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="text-muted fw-semibold">Izin / Sakit</h6>
                        <h3 class="fw-bold mb-0 text-warning">{{ $tidak_hadir_hari_ini }}</h3>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="p-3 badge bg-warning rounded-circle">
                            <i class="ti ti-alert-circle fs-4"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- TABEL AKTIVITAS TERBARU --}}
<div class="row mt-4">
    <div class="col-lg-12 d-flex align-items-stretch">
        <div class="card w-100 shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="card-title fw-semibold mb-4">Aktivitas Absensi Terbaru (Hari Ini)</h5>
                <div class="table-responsive">
                    <table class="table text-nowrap mb-0 align-middle">
                        <thead class="text-dark fs-4">
                            <tr>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Siswa</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Kelas</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Jam Masuk</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Jam Pulang</h6>
                                </th>
                                <th class="border-bottom-0">
                                    <h6 class="fw-semibold mb-0">Status</h6>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayat_terbaru as $row)
                                <tr>
                                    <td class="border-bottom-0">
                                        <h6 class="fw-semibold mb-1">{{ $row->siswa->user->name }}</h6>
                                        <span class="fw-normal text-muted fs-2">{{ $row->siswa->nis }}</span>
                                    </td>
                                    <td class="border-bottom-0">
                                        <p class="mb-0 fw-normal">{{ $row->siswa->kelas->nama_kelas }}</p>
                                    </td>
                                    <td class="border-bottom-0">
                                        <span class="fw-normal">{{ \Carbon\Carbon::parse($row->jam_masuk)->format('H:i') }}</span>
                                    </td>
                                    <td class="border-bottom-0">
                                        <span class="fw-normal">
                                            {{ $row->jam_pulang ? \Carbon\Carbon::parse($row->jam_pulang)->format('H:i') : '-' }}
                                        </span>
                                    </td>
                                    <td class="border-bottom-0">
                                        @if($row->status == 'Hadir')
                                            <span class="badge bg-success rounded-3 fw-semibold">Hadir</span>
                                        @elseif($row->status == 'Terlambat')
                                            <span class="badge bg-warning rounded-3 fw-semibold">Terlambat</span>
                                        @else
                                            <span class="badge bg-danger rounded-3 fw-semibold">{{ $row->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="ti ti-coffee fs-8 d-block mb-2"></i>
                                        Belum ada aktivitas absensi hari ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection