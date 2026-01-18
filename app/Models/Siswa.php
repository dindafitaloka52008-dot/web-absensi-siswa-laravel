<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = ['user_id', 'kelas_id', 'nama_siswa', 'nis', 'jenis_kelamin'];
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function kelas() {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
    public function absensi() {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }
    public function laporan() {
        return $this->hasMany(Laporan::class, 'siswa_id');
    }
}
