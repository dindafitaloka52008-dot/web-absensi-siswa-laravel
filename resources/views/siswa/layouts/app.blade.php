<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Absensi Siswa' }}</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('template-admin/src/assets/images/logos/favicon.png') }}" />
    
    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome (Buat Ikon) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { background-color: #edccff; }
        
        /* Custom Warna Ungu Dinda */
        .bg-purple {
            background: linear-gradient(135deg, #8e44ad, #6c3483);
            color: white;
        }
        .text-purple { color: #8e44ad; }
        .btn-purple {
            background-color: #8e44ad;
            color: white;
            border: none;
        }
        .btn-purple:hover {
            background-color: #7d3c98;
            color: white;
        }
        
        /* Biar Card agak melayang dikit */
        .card-hover:hover {
            transform: translateY(-5px);
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    {{-- Include Header --}}
    @include('siswa.layouts.header')

    {{-- Content Utama --}}
    <div class="container py-4">
        @yield('content')
    </div>

    {{-- Bootstrap Bundle JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>