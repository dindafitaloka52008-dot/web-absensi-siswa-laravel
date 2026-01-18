<?php

namespace App\Http\Controllers\User;

use App\Models\Siswa;
use App\Models\Absensi;
use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function index()
    {
        // dd('Controller Berhasil Dipanggil!');
        // 1. Ambil data user & siswa
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->first();

        // Safety: Kalau user login tapi datanya belum di-link ke siswa
        if (!$siswa) {
            return redirect('/')->with('error', 'Akun anda belum terhubung dengan data siswa.');
        }

        // 2. Ambil data absensi hari ini
        $hariIni = Carbon::today();
        $absensiHariIni = Absensi::where('siswa_id', $siswa->id)
                                ->whereDate('tanggal', $hariIni)
                                ->first();

        // 3. Cek Riwayat Absensi Bulan Ini (Buat ditampilkan di bawah tombol)
        $riwayatBulanIni = Absensi::where('siswa_id', $siswa->id)
                                ->whereMonth('tanggal', Carbon::now()->month)
                                ->latest()
                                ->get();

        // 4. Logic UI Dashboard
        // Tentukan pesan sapaan berdasarkan jam
        $jamSekarang = Carbon::now()->format('H');
        if ($jamSekarang < 11) {
            $sapaan = 'Selamat Pagi,';
        } elseif ($jamSekarang < 15) {
            $sapaan = 'Selamat Siang,';
        } elseif ($jamSekarang < 18) {
            $sapaan = 'Selamat Sore,';
        } else {
            $sapaan = 'Selamat Malam,';
        }

        return view('siswa.dashboard.index', compact('siswa', 'absensiHariIni', 'riwayatBulanIni', 'sapaan'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->first();
        $hariIni = Carbon::today();
        $jamSekarang = Carbon::now(); // Objek Carbon lengkap (Tanggal + Jam)
        
        // 1. AMBIL SETTINGAN DARI DATABASE
        // Format di DB '07:00', kita perlu ubah jadi objek Carbon hari ini jam sekian biar bisa dibandingkan
        $settingMasukStr = Utility::where('u_key', 'jam_masuk')->value('u_value') ? : '06:45';
        $settingPulangStr = Utility::where('u_key', 'jam_pulang')->value('u_value') ? : '15:00';

        // Buat objek Carbon untuk jam batas hari ini
        $batasMasuk = Carbon::createFromTime(
            explode(':', $settingMasukStr)[0], 
            explode(':', $settingMasukStr)[1], 
            0
        );
        
        $batasPulang = Carbon::createFromTime(
            explode(':', $settingPulangStr)[0], 
            explode(':', $settingPulangStr)[1], 
            0
        );

        // Cek apakah sudah absen hari ini
        $cekAbsen = Absensi::where('siswa_id', $siswa->id)
                            ->where('tanggal', $hariIni)
                            ->first();

        if (!$cekAbsen) {
            // --- LOGIC ABSEN MASUK ---
            
            // Tentukan Status: Hadir atau Terlambat?
            // Jika Jam Sekarang LEBIH BESAR DARI Batas Masuk -> Terlambat
            if ($jamSekarang->gt($batasMasuk)) {
                $status = 'Terlambat';
                $pesan = 'Halo ' . $siswa->user->name . ', Anda absen Terlambat (Masuk jam ' . $jamSekarang->format('H:i') . ')';
            } else {
                $status = 'Hadir';
                $pesan = 'Halo ' . $siswa->user->name . ', Anda berhasil absen Masuk Tepat Waktu.';
            }

            Absensi::create([
                'siswa_id' => $siswa->id,
                'tanggal' => $hariIni,
                'jam_masuk' => $jamSekarang,
                'status' => $status, // Simpan status dinamis
            ]);

            return redirect()->back()->with('success', $pesan);

        } elseif ($cekAbsen->jam_pulang == null) {
            // --- LOGIC ABSEN PULANG ---

            // Cek: Apakah Jam Sekarang MASIH KURANG DARI Batas Pulang?
            // Kalau iya, tolak absennya.
            if ($jamSekarang->lt($batasPulang)) {
                return redirect()->back()->with('error', 'Belum waktunya pulang! Jam pulang adalah pukul ' . $settingPulangStr);
            }

            $cekAbsen->update([
                'jam_pulang' => $jamSekarang
            ]);

            return redirect()->back()->with('success', 'Hati-hati di jalan! Sampai jumpa besok.');
            
        } else {
            return redirect()->back()->with('error', 'Anda sudah menyelesaikan absensi hari ini.');
        }
    }
}
