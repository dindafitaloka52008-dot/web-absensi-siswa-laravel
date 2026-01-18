@extends('admin.layouts.app')

@section('css')
{{-- CSS Tambahan --}}
@endsection

@section('content')
{{-- Filter Bar --}}
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin-absensi.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-bold">Tanggal</label>
                <input type="date" class="form-control" name="tanggal" 
                    value="{{ $request->tanggal ?? date('Y-m-d') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Filter Kelas</label>
                <select name="kelas_id" class="form-select">
                    <option value="">-- Semua Kelas --</option>
                    @foreach ($kelas as $kls)
                        <option value="{{ $kls->id }}" {{ $request->kelas_id == $kls->id ? 'selected' : '' }}>
                            {{ $kls->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Tampilkan</button>
                @if (in_array(Auth::user()->role, ['admin', 'guru']))
                    <a href="{{ route('admin-absensi.create') }}" class="btn btn-success">+ Tambah Manual</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Data --}}
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($absensi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->siswa->user->name ?? '-' }}</td>
                            <td><span class="badge bg-secondary">{{ $item->siswa->kelas->nama_kelas ?? '-' }}</span></td>
                            <td>{{ $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') : '-' }}</td>
                            <td>{{ $item->jam_pulang ? \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') : '-' }}</td>
                            <td>
                                @if($item->status == 'Hadir')
                                    <span class="badge bg-success">Hadir</span>
                                @elseif($item->status == 'Izin')
                                    <span class="badge bg-primary text-dark">Izin</span>
                                @elseif($item->status == 'Sakit')
                                    <span class="badge bg-info text-dark">Sakit</span>
                                @elseif($item->status == 'Terlambat')
                                    <span class="badge bg-warning text-dark">Terlambat</span>
                                @else
                                    <span class="badge bg-danger">Alpa</span>
                                @endif
                            </td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin-absensi.edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('admin-absensi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Tidak ada data absensi pada tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    $('#datatable').DataTable();
});

// Script untuk SweetAlert
        function confirmDelete(id) {
            swal({
                title: "Apakah anda yakin?",
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    // Jika pengguna menekan "OK", submit form
                    $('#deleteForm' + id).submit();
                } else {
                    // Jika pengguna menekan "Cancel"
                    swal("Data tidak jadi dihapus!", {
                        icon: "error",
                    });
                }
            });
        }
</script>
@endsection

@section('js')
    <script>
        // Script untuk DataTables
        $(document).ready( function () {
            $('#datatable').DataTable();
        } );

        // Script untuk SweetAlert
        function confirmDelete(id) {
            swal({
                title: "Apakah anda yakin?",
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    // Jika pengguna menekan "OK", submit form
                    $('#deleteForm' + id).submit();
                } else {
                    // Jika pengguna menekan "Cancel"
                    swal("Data tidak jadi dihapus!", {
                        icon: "error",
                    });
                }
            });
        }
    </script>
@endsection
