<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utility;

class UtilityController extends Controller
{
    // Tampilkan Form
    public function index()
    {
        // Ambil data dari database, kalau gak ada kasih default
        $jamMasuk = Utility::where('u_key', 'jam_masuk')->value('u_value') ?? '06:45';
        $jamPulang = Utility::where('u_key', 'jam_pulang')->value('u_value') ?? '15:00';

        return view('admin.utility.index', compact('jamMasuk', 'jamPulang'));
    }

    // Simpan Perubahan
    public function update(Request $request)
    {
        $request->validate([
            'jam_masuk' => 'required',
            'jam_pulang' => 'required',
        ]);

        // Pakai updateOrCreate: Kalau ada diupdate, kalau belum ada dibuat baru
        Utility::updateOrCreate(
            ['u_key' => 'jam_masuk'],
            ['u_value' => $request->jam_masuk]
        );

        Utility::updateOrCreate(
            ['u_key' => 'jam_pulang'],
            ['u_value' => $request->jam_pulang]
        );

        return redirect()->back()->with('success', 'Pengaturan Jam Berhasil Disimpan!');
    }
}