<?php

namespace App\Http\Controllers;

//import model product
use App\Models\User; 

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
 return view('siswa.dashboard');
}
}