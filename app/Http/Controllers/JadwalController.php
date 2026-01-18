<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Kelas;

class JadwalController extends Controller
{
    // Variabel untuk data umum
    protected $title = 'Jadwal';
    protected $menu = 'jadwal';
    protected $directory = 'admin.jadwal';

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;

        // Ambil data jadwal beserta relasi kelasnya biar nama kelas muncul
        $data['jadwal'] = Jadwal::with('kelas')->latest()->get();

        return view($this->directory . '.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        
        // Ambil data kelas untuk pilihan dropdown
        $data['kelas'] = Kelas::all();

        return view($this->directory . '.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $validatedData = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'hari' => 'required',
            'mata_pelajaran' => 'required|max:255',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        // 2. Simpan
        $jadwal = Jadwal::create($validatedData);

        // 3. Redirect
        if ($jadwal) {
            return redirect()->route('jadwal.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Jadwal Berhasil Ditambahkan!'
            ]);
        } else {
            return redirect()->route('jadwal.index')->with([
                'status' => 'danger',
                'title' => 'Gagal',
                'message' => 'Jadwal Gagal Ditambahkan!'
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;

        $data['jadwal'] = Jadwal::findOrFail($id);
        $data['kelas'] = Kelas::all(); // Tetap butuh data kelas buat edit

        return view($this->directory . '.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        // 1. Validasi
        $validatedData = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'hari' => 'required',
            'mata_pelajaran' => 'required|max:255',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);

        // 2. Update
        $updateProcess = $jadwal->update($validatedData);

        // 3. Redirect
        if ($updateProcess) {
            return redirect()->route('jadwal.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Jadwal Berhasil Diubah!'
            ]);
        } else {
            return redirect()->route('jadwal.index')->with([
                'status' => 'danger',
                'title' => 'Gagal',
                'message' => 'Jadwal Gagal Diubah!'
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        if ($jadwal) {
            $jadwal->delete();

            return redirect()->route('jadwal.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Jadwal Berhasil Dihapus!'
            ]);
        } else {
            return redirect()->route('jadwal.index')->with([
                'status' => 'danger',
                'title' => 'Gagal',
                'message' => 'Data Gagal Dihapus!'
            ]);
        }
    }
}