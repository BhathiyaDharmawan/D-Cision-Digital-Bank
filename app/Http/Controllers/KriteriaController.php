<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    public function index()
    {
        // Mengambil kriteria utama
        $kriterias = DB::table('kriterias')->get();

        // Mengambil sub-kriteria dan mengelompokkannya
        $subKriterias = DB::table('sub_kriterias')->get()->groupBy('kriteria_id');

        // Diarahkan ke view admin yang baru kita buat
        return view('admin.kriteria.index', compact('kriterias', 'subKriterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kriteria' => 'required',
            'nama_kriteria' => 'required',
        ]);

        DB::table('kriterias')->insert([
            'kode_kriteria' => $request->kode_kriteria,
            'nama_kriteria' => $request->nama_kriteria,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return back()->with('success', 'Kriteria berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        // Hapus kriteria berdasarkan ID
        DB::table('kriterias')->where('id', $id)->delete();

        return back()->with('success', 'Kriteria berhasil dihapus!');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama_kriteria' => 'required']);

        DB::table('kriterias')->where('id', $id)->update([
            'kode_kriteria' => $request->kode_kriteria,
            'nama_kriteria' => $request->nama_kriteria,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Kriteria berhasil diperbarui!');
    }
}
