<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Kelas;
use Carbon\Carbon;

class LaporanController extends Controller
{
    protected $title = 'Laporan Absensi';
    protected $menu = 'laporan';
    protected $directory = 'admin.laporan';

    // 1. Halaman Utama Laporan (Pakai Pagination)
    public function index(Request $request)
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        $data['kelas'] = Kelas::all(); // Untuk dropdown filter

        // Panggil fungsi query builder (biar gak nulis ulang logic filter)
        $query = $this->getFilteredQuery($request);

        // Pakai pagination biar halaman gak berat
        $data['absensi'] = $query->paginate(10)->withQueryString(); 

        return view($this->directory . '.index', $data);
    }

    // 2. Halaman Cetak (Tanpa Pagination - Load Semua)
    public function print(Request $request)
    {
        $query = $this->getFilteredQuery($request);
        
        // Ambil SEMUA data (get) bukan paginate
        $data['absensi'] = $query->get();
        
        // Kirim info filter buat judul laporan
        $data['filter'] = [
            'startDate' => $request->start_date,
            'endDate' => $request->end_date,
            'kelas' => $request->kelas_id ? Kelas::find($request->kelas_id)->nama_kelas : 'Semua Kelas',
        ];

        return view($this->directory . '.print', $data);
    }

    // --- Private Function: Logic Filter Pusat ---
    private function getFilteredQuery(Request $request)
    {
        $query = Absensi::with(['siswa', 'siswa.kelas'])->latest();

        // Filter Tanggal (Start - End)
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->whereDate('tanggal', $request->start_date);
        }

        // Filter Kelas
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        // Filter Pencarian Nama Siswa
        if ($request->filled('search')) {
            $query->whereHas('siswa.user', function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        return $query;
    }
}