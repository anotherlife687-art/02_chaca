<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengampu;
use App\Models\Tugas;

class GuruController extends Controller
{
    public function index()
    {
        $pengampus = Pengampu::with('mapel')
            ->where('guru_id', Auth::id())
            ->get();

        return view('guru.dashboard', compact('pengampus'));
    }

    public function showMapel(Pengampu $pengampu)
    {
        abort_if($pengampu->guru_id !== Auth::id(), 403);

        $tugas = Tugas::where('pengampu_id', $pengampu->id)->get();
        return view('guru.mapel.show', compact('pengampu', 'tugas'));
    }

    public function storeTugas(Request $request)
    {
        $request->validate([
            'pengampu_id' => 'required|exists:pengampus,id',
            'judul'       => 'required|string|max:255',
            'deadline'    => 'required|date',
        ]);

        Pengampu::where('id', $request->pengampu_id)
            ->where('guru_id', Auth::id())
            ->firstOrFail();

        Tugas::create([
            'pengampu_id' => $request->pengampu_id,
            'judul'       => $request->judul,
            'deadline'    => $request->deadline,
            'tanggal'     => now()->toDateString(),
        ]);

        return back()->with('success', 'Tugas berhasil ditambahkan');
    }

    public function editTugas($id)
    {
        $tugas = Tugas::findOrFail($id);
        return view('guru.tugas.edit', compact('tugas'));
    }

    public function deleteTugas($id)
    {
        Tugas::findOrFail($id)->delete();
        return back()->with('success', 'Tugas berhasil dihapus');
    }

    public function updateTugas(Request $request, $id)
{
    $request->validate([
        'judul'    => 'required|string|max:255',
        'deadline' => 'required|date',
    ]);

    $tugas = Tugas::where('id', $id)
        ->whereHas('pengampu', function ($q) {
            $q->where('guru_id', Auth::id());
        })
        ->firstOrFail();

    $tugas->update([
        'judul'    => $request->judul,
        'deadline' => $request->deadline,
    ]);

    return redirect()->route('guru.mapel.show', $tugas->pengampu_id)
        ->with('success', 'Tugas berhasil diupdate');
}
}