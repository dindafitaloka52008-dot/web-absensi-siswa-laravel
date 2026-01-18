<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Absensi</title>
    {{-- Menggunakan CSS Bootstrap dari CDN biar tabelnya rapi pas diprint --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* CSS Khusus Print */
        @media print {
            .no-print { display: none; }
            body { -webkit-print-color-adjust: exact; }
        }
        body { font-family: sans-serif; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid black; padding-bottom: 20px; }
        .header h2 { margin: 0; text-transform: uppercase; }
        .header p { margin: 0; font-size: 14px; }
    </style>
</head>
<body>

    {{-- KOP LAPORAN --}}
    <div class="header">
        <h2>Laporan Absensi Siswa</h2>
        <p>SMK NEGERI 2 KOTA MOJOKERTO</p>
        <p>Jalan Pulorejo, Kelurahan Pulorejo, Kecamatan Prajurit Kulon, Kota Mojokerto, Jawa Timur</p>
        <br>
        <div class="text-start">
            <strong>Filter:</strong> {{ $filter['kelas'] }} <br>
            <strong>Periode:</strong> 
            {{ $filter['startDate'] ? \Carbon\Carbon::parse($filter['startDate'])->translatedFormat('d F Y') : 'Awal' }}
            s/d 
            {{ $filter['endDate'] ? \Carbon\Carbon::parse($filter['endDate'])->translatedFormat('d F Y') : 'Sekarang' }}
        </div>
    </div>

    {{-- TABEL DATA --}}
    <table class="table table-bordered table-sm">
        <thead class="table-light text-center">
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
            @foreach ($absensi as $row)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->tanggal)->translatedFormat('d F Y') }}</td>
                    <td>{{ $row->siswa->user->name ?? '-' }}</td>
                    <td class="text-center">{{ $row->siswa->kelas->nama_kelas ?? '-' }}</td>
                    <td class="text-center">{{ $row->jam_masuk ?? '-' }}</td>
                    <td class="text-center">{{ $row->jam_pulang ?? '-' }}</td>
                    <td class="text-center">{{ $row->status }}</td>
                    <td>{{ $row->keterangan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Tanda Tangan --}}
    <div class="row mt-5">
        <div class="col-4 offset-8 text-center">
            <p>Mojokerto, {{ date('d F Y') }}</p>
            <p>Mengetahui,</p>
            <br><br><br>
            <p><strong>( _______________________ )</strong></p>
            <p>Kepala Tata Usaha</p>
        </div>
    </div>

    <script>
        // Otomatis trigger print saat halaman dibuka
        window.print();
    </script>

</body>
</html>