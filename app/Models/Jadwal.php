<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = ['kelas_id', 'hari', 'mata_pelajaran', 'jam_mulai', 'jam_selesai'];   
    public function kelas() {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}
