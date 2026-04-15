<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $fillable = [
    'pengampu_id',
    'judul',
    'deadline'
];


    public function pengampu()
    {
        return $this->belongsTo(Pengampu::class);
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }
}