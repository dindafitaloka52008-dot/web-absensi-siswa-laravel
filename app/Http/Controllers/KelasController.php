<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    // Variabel untuk data umum
    protected $title = 'Kelas';
    protected $menu = 'kelas';
    protected $directory = 'admin.kelas';

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;

        // Mengambil data kelas terbaru
        $data['kelas'] = Kelas::latest()->get();

        return view($this->directory . '.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;

        return view($this->directory . '.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi data
        $validatedData = $request->validate([
            'nama_kelas' => 'required|max:50', // Contoh: XII RPL 3
            'wali_kelas' => 'required|max:255', // Contoh: Bu Minarsih
        ]);

        // 2. Simpan data
        $kelas = Kelas::create($validatedData);

        // 3. Redirect
        if ($kelas) {
            return redirect()->route('kelas.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Kelas Berhasil Ditambahkan!'
            ]);
        } else {
            return redirect()->route('kelas.index')->with([
                'status' => 'danger',
                'title' => 'Gagal',
                'message' => 'Data Kelas Gagal Ditambahkan!'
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

        $data['kelas'] = Kelas::findOrFail($id);

        return view($this->directory . '.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kelas = Kelas::findOrFail($id);

        // 1. Validasi
        $validatedData = $request->validate([
            'nama_kelas' => 'required|max:50',
            'wali_kelas' => 'required|max:255',
        ]);

        // 2. Update data
        $updateProcess = $kelas->update($validatedData);

        // 3. Redirect
        if ($updateProcess) {
            return redirect()->route('kelas.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Kelas Berhasil Diubah!'
            ]);
        } else {
            return redirect()->route('kelas.index')->with([
                'status' => 'danger',
                'title' => 'Gagal',
                'message' => 'Data Kelas Gagal Diubah!'
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kelas = Kelas::findOrFail($id);

        if ($kelas) {
            $kelas->delete();

            return redirect()->route('kelas.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Kelas Berhasil Dihapus!'
            ]);
        } else {
            return redirect()->route('kelas.index')->with([
                'status' => 'danger',
                'title' => 'Gagal',
                'message' => 'Data Kelas Gagal Dihapus!'
            ]);
        }
    }
}