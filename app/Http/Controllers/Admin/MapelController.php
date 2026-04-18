<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use App\Models\Pengampu;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index()
{
    $mapels = Mapel::with('pengampus.guru')
                ->latest()
                ->paginate(10);

    return view('admin.mapel.index', compact('mapels'));
}



public function create()
{
    // ambil semua guru/pengampu yang BELUM punya mapel
    $pengampus = User::where('role', 'pengampu')
        ->whereDoesntHave('pengampus') // relasi ke tabel pengampus
        ->get();

    return view('admin.mapel.create', compact('pengampus'));
}

public function edit(Mapel $mapel)
{
    $pengampus = User::where('role', 'guru')
        ->whereDoesntHave('pengampus', function ($q) use ($mapel) {
            $q->where('mapel_id', '!=', $mapel->id);
        })
        ->get();

    return view('admin.mapel.edit', compact('mapel', 'pengampus'));
}



public function store(Request $request)
{
    $request->validate([
        'name'   => 'required',
        'durasi' => 'required|numeric',
    ]);

    $name = strtolower(trim($request->name)); // ★ NORMALISASI

    // ★ CEK MANUAL case-insensitive
    if (Mapel::whereRaw('LOWER(name) = ?', [$name])->exists()) {
        return back()
            ->withErrors(['name' => 'Mapel tersebut sudah terdaftar'])
            ->withInput();
    }

    Mapel::create([
        'name'   => ucwords($name), // ✅ SIMPAN RAPI
        'durasi' => $request->durasi,
    ]);

    return redirect()->route('admin.mapel.index')
        ->with('success', 'Mapel berhasil ditambahkan');
}





    public function show(Mapel $mapel)
    {
        return view('admin.mapel.show', compact('mapel'));
    }


public function update(Request $request, Mapel $mapel)
{
    $request->validate([
        'name'   => 'required',
        'durasi' => 'required|numeric',
    ]);

    $name = strtolower(trim($request->name)); // ★

    // ★ cek selain dirinya sendiri
    if (
        Mapel::whereRaw('LOWER(name) = ?', [$name])
            ->where('id', '!=', $mapel->id)
            ->exists()
    ) {
        return back()
            ->withErrors(['name' => 'Mapel tersebut sudah terdaftar'])
            ->withInput();
    }

    $mapel->update([
        'name'   => ucwords($name), // ✅ SIMPAN RAPI
        'durasi' => $request->durasi,
    ]);

    return redirect()->route('admin.mapel.index')
        ->with('success', 'Mapel berhasil diupdate');
}





    public function destroy(Mapel $mapel)
    {
        $mapel->delete();

        return redirect()->route('admin.mapel.index')
            ->with('success', 'Mapel berhasil dihapus');
    }
}