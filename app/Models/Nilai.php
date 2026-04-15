<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tugas;

class Nilai extends Model
{
    protected $table = 'nilais';

    protected $fillable = [
    'siswa_id',
    'tugas_id',
    'guru_id',
    'mapel_id',
    'nilai'
    ];

    // Relasi (optional)
    public function siswa() {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function guru() {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function tugas() {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }

      public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }
}