<?php

namespace App\Models;

use App\Models\Nilai;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pengampu;

class Mapel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'durasi',
    ];

    // ✅ RELASI KE PENGAMPU (SANTRIKODING STYLE)
    public function pengampus()
    {
        return $this->hasMany(Pengampu::class);
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }
}