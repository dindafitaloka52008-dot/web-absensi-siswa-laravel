<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Kelas;
use Carbon\Carbon;

class AdminAbsensiController extends Controller
{
    protected $title = 'Data Absensi';
    protected $menu = 'absensi';
    protected $directory = 'admin.absensi';

    public function index(Request $request)
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;

        // --- Fitur Filter ---
        // Default tanggal hari ini jika tidak ada filter
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $kelasId = $request->input('kelas_id');

        $query = Absensi::with(['siswa', 'siswa.kelas'])
                        ->whereDate('tanggal', $tanggal)
                        ->latest();

        // Jika user memfilter kelas
        if ($kelasId) {
            $query->whereHas('siswa', function($q) use ($kelasId) {
                $q->where('kelas_id', $kelasId);
            });
        }

        $data['absensi'] = $query->get();
        $data['kelas'] = Kelas::all(); // Untuk dropdown filter
        $data['request'] = $request; // Kirim inputan user balik ke view

        return view($this->directory . '.index', $data);
    }

    public function create()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        
        // Ambil semua siswa diurutkan per kelas biar rapi milihnya
        $data['siswas'] = Siswa::with('kelas')
                        ->orderBy('kelas_id')
                        ->orderBy('nama')
                        ->get();

        return view($this->directory . '.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'jam_masuk' => 'nullable',
            'jam_pulang' => 'nullable',
        ]);

        Absensi::create([
            'siswa_id' => $request->siswa_id,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
            'jam_masuk' => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('admin-absensi.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data Absensi Berhasil Ditambahkan Manual!'
        ]);
    }

    public function edit($id)
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        
        $data['absensi'] = Absensi::findOrFail($id);
        
        // Tetap butuh data siswa buat jaga-jaga kalau mau ganti orang (jarang terjadi sih)
        $data['siswas'] = Siswa::with('kelas')->get();

        return view($this->directory . '.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);

        $request->validate([
            'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
            'tanggal' => 'required|date',
        ]);

        $absensi->update([
            'tanggal' => $request->tanggal,
            'status' => $request->status,
            'jam_masuk' => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('admin-absensi.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data Absensi Berhasil Diupdate!'
        ]);
    }

    public function destroy($id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return redirect()->route('admin-absensi.index')->with([
            'status' => 'success',
            'title' => 'Berhasil',
            'message' => 'Data Absensi Dihapus!'
        ]);
    }
}