<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Jadwal;
use App\Models\Utility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
    {
        // Di dalam function run()
        Utility::create(['u_key' => 'jam_masuk', 'u_value' => '06:45']);
        Utility::create(['u_key' => 'jam_pulang', 'u_value' => '15:00']);

        // 1. Buat Akun Users (Admin, Petugas, Guru)
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'), // password default
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas Piket',
            'email' => 'petugas@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Pak Guru Budi',
            'email' => 'guru@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        // 2. Buat Akun User khusus Siswa 
        // (Disimpan ke variabel $userSiswa biar ID-nya bisa dipakai di tabel siswa)
        $userSiswa = User::create([
            'name' => 'Dinda Fitaloka',
            'email' => 'dinda@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        // 3. Buat Data Kelas
        // (Disimpan ke variabel $kelas biar ID-nya bisa dipakai di tabel siswa & jadwal)
        $kelas = Kelas::create([
            'nama_kelas' => 'XII RPL 3',
            'wali_kelas' => 'Bu Minarsih',
        ]);

        // 4. Buat Data Profil Siswa
        // Mengawinkan User ID dan Kelas ID di sini
        Siswa::create([
            'user_id' => $userSiswa->id, // Relasi ke tabel users
            'kelas_id' => $kelas->id,    // Relasi ke tabel kelas
            'nama' => 'Dinda Fitaloka',
            'nis' => '12345678',         // Dummy NIS
            'jenis_kelamin' => 'P',
        ]);

        // 5. Buat Data Jadwal Dummy
        Jadwal::create([
            'kelas_id' => $kelas->id,
            'hari' => 'Senin',
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '09:00:00',
            'mata_pelajaran' => 'Pemrograman Web',
        ]);
    }
}
