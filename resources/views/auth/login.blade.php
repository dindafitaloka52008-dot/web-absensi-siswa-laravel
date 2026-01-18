<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Absensi</title>
    {{-- Bootstrap 5 & Font Awesome --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            /* Background Ungu Utama */
            background-color: #d7bde2; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background-color: #e8daef; /* Ungu lebih muda untuk card */
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 40px 30px;
            width: 100%;
            max-width: 400px;
            position: relative;
        }
        .user-icon-container {
            position: absolute;
            top: -40px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 80px;
            background-color: #e8daef; /* Samain dengan warna card */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 5px solid #d7bde2; /* Border nyambung ke background */
        }
        .user-icon {
            font-size: 40px;
            color: #f1948a; /* Warna pink/merah muda ikon profil sesuai mockup */
        }
        .form-control {
            background-color: #f4ecf7; /* Inputan agak abu/ungu sangat muda */
            border: none;
            border-radius: 25px; /* Membulat */
            padding: 12px 20px;
            margin-bottom: 20px;
            color: #5b2c6f;
        }
        .form-control:focus {
            background-color: #fff;
            box-shadow: none;
            border: 2px solid #af7ac5;
        }
        .btn-login {
            background-color: #bf00ff; /* Tombol Ungu Tua */
            border: none;
            border-radius: 25px;
            padding: 12px;
            width: 100%;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-login:hover {
            background-color: #a569bd;
        }
        .login-title {
            margin-top: 30px;
            margin-bottom: 30px;
            color: #6c3483;
            text-align: center;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="login-card">
            
            {{-- Ikon Bulat di Atas --}}
            <div class="user-icon-container">
                <i class="fa-solid fa-user user-icon"></i>
            </div>

            {{-- Judul (Opsional, di mockup gak ada teks tapi biar jelas) --}}
            <h4 class="login-title">LOGIN</h4>

            {{-- Form Login Bawaan Laravel Breeze --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Error Message (Muncul kalau password salah) --}}
                @if ($errors->any())
                    <div class="alert alert-danger py-2" style="font-size: 14px; border-radius: 15px;">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Input Email --}}
                <div class="form-group">
                    <input type="email" name="email" class="form-control" placeholder="Email Address" required autofocus value="{{ old('email') }}">
                </div>

                {{-- Input Password --}}
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>

                {{-- Tombol Login --}}
                <button type="submit" class="btn btn-login mt-2">
                    MASUK
                </button>

                {{-- Link Lupa Password (Opsional) --}}
                {{-- <div class="text-center mt-3">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" style="color: #8e44ad; text-decoration: none; font-size: 12px;">
                            Lupa Password?
                        </a>
                    @endif
                </div> --}}
            </form>
        </div>
    </div>

</body>
</html>