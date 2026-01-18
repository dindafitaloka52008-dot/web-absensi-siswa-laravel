<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    // Variabel untuk data umum
    protected $title = 'Data Siswa';
    protected $menu = 'siswa';
    protected $directory = 'admin.siswa';

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;

        // Ambil data siswa + relasi kelas + relasi user
        $data['siswa'] = Siswa::with(['kelas', 'user'])->latest()->get();

        return view($this->directory . '.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['title'] = $this->title;
        $data['menu'] = $this->menu;
        
        // Butuh data kelas untuk dropdown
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
            'nama' => 'required|max:255',
            'nis' => 'required|unique:siswas,nis',
            'email' => 'required|email|unique:users,email', // Email untuk akun login
            'jenis_kelamin' => 'required|in:L,P',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        // Menggunakan DB Transaction biar kalau gagal satu, gagal semua (aman)
        DB::beginTransaction();

        try {
            // A. Buat Akun User Dulu
            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->nis), // Password default = NIS
                'role' => 'siswa',
            ]);

            // B. Buat Data Siswa (Link ke User & Kelas)
            Siswa::create([
                'user_id' => $user->id,
                'kelas_id' => $request->kelas_id,
                'nama' => $request->nama,
                'nis' => $request->nis,
                'jenis_kelamin' => $request->jenis_kelamin,
            ]);

            DB::commit(); // Simpan permanen jika sukses

            return redirect()->route('siswa.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Siswa & Akun Login Berhasil Dibuat!'
            ]);

        } catch (\Exception $e) {
            DB::rollback(); // Batalkan jika ada error
            
            return redirect()->route('siswa.index')->with([
                'status' => 'danger',
                'title' => 'Gagal',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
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

        $data['siswa'] = Siswa::with('user')->findOrFail($id);
        $data['kelas'] = Kelas::all();

        return view($this->directory . '.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = User::findOrFail($siswa->user_id); // Ambil user terkait

        // 1. Validasi
        $request->validate([
            'nama' => 'required|max:255',
            'nis' => 'required|unique:siswas,nis,' . $id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'jenis_kelamin' => 'required|in:L,P',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        DB::beginTransaction();

        try {
            // A. Update Data Siswa
            $siswa->update([
                'nama' => $request->nama,
                'nis' => $request->nis,
                'jenis_kelamin' => $request->jenis_kelamin,
                'kelas_id' => $request->kelas_id,
            ]);

            // B. Update Data User (Nama & Email)
            $user->update([
                'name' => $request->nama,
                'email' => $request->email,
            ]);
            
            // C. Jika ingin reset password (Opsional, jika admin input password baru)
            if ($request->filled('password')) {
                $user->update(['password' => Hash::make($request->password)]);
            }

            DB::commit();

            return redirect()->route('siswa.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Siswa Berhasil Diubah!'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('siswa.index')->with([
                'status' => 'danger',
                'title' => 'Gagal',
                'message' => 'Gagal mengubah data!'
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = User::find($siswa->user_id);

        DB::beginTransaction();
        try {
            // Hapus Siswa dulu
            $siswa->delete();
            
            // Hapus User Login-nya juga biar bersih
            if($user) {
                $user->delete();
            }

            DB::commit();
            return redirect()->route('siswa.index')->with([
                'status' => 'success',
                'title' => 'Berhasil',
                'message' => 'Data Siswa & Akun Berhasil Dihapus!'
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('siswa.index')->with([
                'status' => 'danger',
                'title' => 'Gagal',
                'message' => 'Gagal menghapus data!'
            ]);
        }
    }
}