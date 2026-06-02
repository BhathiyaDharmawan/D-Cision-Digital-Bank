<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubKriteriaController extends Controller
{
    public function index()
    {
        // PERBAIKAN: Gunakan alias yang jelas agar ID sub_kriteria tidak tertukar dengan ID kriteria
        $subKriterias = DB::table('sub_kriterias')
            ->join('kriterias', 'sub_kriterias.kriteria_id', '=', 'kriterias.id')
            ->select(
                'sub_kriterias.*', 
                'kriterias.nama_kriteria as nama_induk' // Alias agar tidak bentrok
            )
            ->get();

        // Ambil kriteria untuk dropdown di modal
        $kriterias = DB::table('kriterias')->get();

        return view('admin.subkriteria.index', compact('subKriterias', 'kriterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kriteria_id' => 'required',
            'nama_sub' => 'required'
        ]);

        DB::table('sub_kriterias')->insert([
            'kriteria_id' => $request->kriteria_id,
            'nama_sub' => $request->nama_sub,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Sub-Kriteria berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        // Pastikan validasi juga ada di update untuk keamanan tesis Anda
        $request->validate([
            'kriteria_id' => 'required',
            'nama_sub' => 'required'
        ]);

        DB::table('sub_kriterias')->where('id', $id)->update([
            'kriteria_id' => $request->kriteria_id,
            'nama_sub' => $request->nama_sub,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Sub-Kriteria diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('sub_kriterias')->where('id', $id)->delete();
        return back()->with('success', 'Sub-Kriteria berhasil dihapus!');
    }
}