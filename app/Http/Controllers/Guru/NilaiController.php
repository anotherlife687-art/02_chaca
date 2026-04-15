<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nilai;
use App\Models\User;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    // ================= INPUT NILAI =================
    public function inputNilaiTugas($tugasId)
    {
        $tugas = Tugas::with('pengampu')->findOrFail($tugasId);
        $siswas = User::where('role', 'siswa')->get();
        $nilais = Nilai::where('tugas_id', $tugasId)->get();

        $nilaiList = $nilais->pluck('nilai', 'siswa_id')->toArray();
        $nilais_id = $nilais->pluck('id', 'siswa_id')->toArray();

        return view('guru.nilai.index', compact(
            'tugas',
            'siswas',
            'nilaiList',
            'nilais_id'
        ));
    }

    // ================= SIMPAN / UPDATE BULK =================
    public function store(Request $request)
    {
        $request->validate([
            'tugas_id' => 'required|exists:tugas,id',
            'nilai'    => 'array'
        ]);

        $tugas = Tugas::with('pengampu')->findOrFail($request->tugas_id);

        foreach ($request->nilai ?? [] as $siswaId => $nilai) {
            if ($nilai !== null) {
                Nilai::updateOrCreate(
                    [
                        'siswa_id' => $siswaId,
                        'tugas_id' => $request->tugas_id,
                    ],
                    [
                        'guru_id'  => Auth::id(),
                        'nilai'    => $nilai,
                        'mapel_id' => $tugas->pengampu?->mapel_id,
                    ]
                );
            }
        }

        return back()->with('success', 'Nilai berhasil disimpan');
    }

    // ================= HAPUS =================
    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return back()->with('success', 'Nilai berhasil dihapus');
    }

    // ================= EDIT =================
    public function edit(Nilai $nilai)
    {
        $nilai->load(['siswa', 'mapel', 'tugas']);
        return view('guru.nilai.edit', compact('nilai'));
    }

    // ================= UPDATE =================
    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'nilai' => 'required|numeric|min:0|max:100'
        ]);

        $nilai->update([
            'nilai' => $request->nilai
        ]);

        // 🔥 PENTING: redirect ke halaman index nilai tugas
        return redirect()
            ->route('guru.nilai.tugas', $nilai->tugas_id)
            ->with('success', 'Nilai berhasil diupdate');
    }

    // ================= DETAIL =================
    public function show(Nilai $nilai)
    {
        $nilai->load(['siswa','mapel','tugas']);
        return view('guru.nilai.show', compact('nilai'));
    }
}