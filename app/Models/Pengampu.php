<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Tugas;

class Pengampu extends Model
{
    use HasFactory;

    protected $fillable = [
        'mapel_id',
        'guru_id',
    ];

    // ✅ relasi ke mapel
    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    // ✅ relasi ke guru (user)
    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function tugas()
{
    return $this->hasMany(Tugas::class);
}

}