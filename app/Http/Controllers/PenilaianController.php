<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function index()
    {
        $alternatifs = DB::table('alternatifs')->get();
        $subKriterias = DB::table('sub_kriterias')->get();
        
        // Ambil data penilaian yang sudah ada untuk ditampilkan di input
        $penilaianData = DB::table('penilaians')->get();
        $existingValues = [];
        foreach ($penilaianData as $p) {
            $existingValues[$p->alternatif_id][$p->sub_kriteria_id] = $p->nilai;
        }

        return view('admin.penilaian.index', compact('alternatifs', 'subKriterias', 'existingValues'));
    }

    public function store(Request $request)
    {
        $inputNilai = $request->input('nilai'); // Ambil array [alt_id][sub_id]

        DB::transaction(function () use ($inputNilai) {
            foreach ($inputNilai as $altId => $subs) {
                foreach ($subs as $subId => $nilai) {
                    // Gunakan updateOrInsert agar jika data sudah ada diupdate, jika belum dibuat baru
                    DB::table('penilaians')->updateOrInsert(
                        ['alternatif_id' => $altId, 'sub_kriteria_id' => $subId],
                        ['nilai' => $nilai, 'updated_at' => now()]
                    );
                }
            }
        });

        return back()->with('success', 'Semua nilai berhasil diperbarui!');
    }
}