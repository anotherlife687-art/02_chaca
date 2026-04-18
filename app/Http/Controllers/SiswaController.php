<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Auth;
//import model product
use App\Models\User;
use App\Models\Nilai;

//import return type View
use Illuminate\View\View;

class SiswaController extends Controller
{
    /**
     * index
     *
     * @return void
     */
   public function index()
{
    $nilai = \App\Models\Nilai::with([
            'tugas.pengampu.guru',
            'tugas.pengampu.mapel'
        ])
        ->where('siswa_id', auth::id())
        ->get();

    return view('siswa.dashboard', compact('nilai'));
}

}