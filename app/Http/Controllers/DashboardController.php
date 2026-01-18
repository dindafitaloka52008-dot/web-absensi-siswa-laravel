<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Absensi;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Variabel untuk data umum
    protected $title = 'Dashboard';
    protected $menu = 'dashboard';
    protected $directory = 'admin.dashboard';

    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;

        // 1. Data Card Statistik
        $hariIni = Carbon::today();
        
        // Total Siswa Aktif
        $data['total_siswa'] = Siswa::count();
        
        // Total Kelas
        $data['total_kelas'] = Kelas::count();
        
        // Yang sudah Absen Masuk Hari Ini (Hadir/Terlambat)
        $data['hadir_hari_ini'] = Absensi::whereDate('tanggal', $hariIni)
                                        ->whereIn('status', ['Hadir', 'Terlambat'])
                                        ->count();
                                        
        // Yang Izin/Sakit/Alpa Hari Ini
        $data['tidak_hadir_hari_ini'] = Absensi::whereDate('tanggal', $hariIni)
                                            ->whereIn('status', ['Izin', 'Sakit', 'Alpa'])
                                            ->count();

        // 2. Data Tabel (5 Absensi Terakhir yang baru masuk hari ini)
        $data['riwayat_terbaru'] = Absensi::with(['siswa', 'siswa.kelas'])
                                        ->whereDate('tanggal', $hariIni)
                                        ->latest('updated_at') // Urutkan dari yang paling baru update
                                        ->limit(5)
                                        ->get();

        return view($this->directory . '.index', $data);
    }
}
