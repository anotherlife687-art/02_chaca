<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengampu;
use App\Models\Mapel;
use App\Models\User;
use Illuminate\Http\Request;

class PengampuController extends Controller
{
   public function index(Request $request)
{
    $pengampus = User::where('role', 'guru')

        // 🔥 TAMBAHAN WAJIB (INI KUNCINYA)
        ->whereHas('pengampus')

        ->with(['pengampus.mapel'])
        ->when($request->search, function ($query) use ($request) {
            $query->where('name', 'like', '%'.$request->search.'%')
                  ->orWhereHas('pengampus.mapel', function ($q) use ($request) {
                      $q->where('name', 'like', '%'.$request->search.'%');
                  });
        })
        ->paginate(10);

    return view('admin.pengampu.index', compact('pengampus'));
}




public function create(Request $request)
{
    $guruId = $request->guru_id;

    // semua guru
    $gurus = User::where('role', 'guru')->get();

    // mapel (bisa kamu filter lagi kalau mau)
    $mapels = Mapel::all();

    return view('admin.pengampu.create', compact(
        'gurus',
        'mapels',
        'guruId'
    ));
}




   public function store(Request $request)
{
    $request->validate([
        'guru_id' => 'required|exists:users,id',
        'mapel_id' => [
            'required',
            'exists:mapels,id',
            function ($attr, $value, $fail) use ($request) {
                $exists = Pengampu::where('guru_id', $request->guru_id)
                    ->where('mapel_id', $value)
                    ->exists();

                if ($exists) {
                    $fail('Guru ini sudah mengampu mapel tersebut.');
                }
            }
        ],
    ]);

    // 🔥 INI YANG HILANG
    Pengampu::create([
        'guru_id'  => $request->guru_id,
        'mapel_id' => $request->mapel_id,
    ]);

    return redirect()
        ->route('admin.pengampu.index')
        ->with('success', 'Pengampu berhasil ditambahkan');
}


   public function edit(Pengampu $pengampu)
{
    // semua guru
    $gurus = User::where('role', 'guru')->get();

    // semua pengampu milik guru ini
    $pengampusGuru = Pengampu::with('mapel')
        ->where('guru_id', $pengampu->guru_id)
        ->get();

    // mapel yang sudah diampu guru
    $mapelSudahDiampu = $pengampusGuru->pluck('mapel_id');

    // mapel yang masih bisa ditambahkan
    $mapelsTersedia = Mapel::whereNotIn('id', $mapelSudahDiampu)->get();

    return view('admin.pengampu.edit', compact(
        'pengampu',
        'gurus',
        'pengampusGuru',
        'mapelsTersedia'
    ));
}





    public function update(Request $request, Pengampu $pengampu)
{
    $request->validate([
        'mapel_id' => 'required',
        'guru_id'  => 'required',
    ]);

    $pengampu->update([
        'mapel_id' => $request->mapel_id,
        'guru_id'  => $request->guru_id,
    ]);

    return redirect()
        ->route('admin.pengampu.index')
        ->with('success','Pengampu berhasil diupdate');
}


    public function destroy(Pengampu $pengampu)
{
    $pengampu->delete();

    return redirect()
        ->route('admin.pengampu.index')
        ->with('success', 'Pengampu berhasil dihapus');
}


public function destroyByGuru($guruId)
{
    Pengampu::where('guru_id', $guruId)->delete();

    return redirect()
        ->route('admin.pengampu.index')
        ->with('success', 'Data pengampu berhasil dihapus.');
}



}