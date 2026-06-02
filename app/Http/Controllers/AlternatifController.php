<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlternatifController extends Controller
{
    public function index()
    {
        $alternatifs = DB::table('alternatifs')->get();
        return view('admin.alternatif.index', compact('alternatifs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bank' => 'required|unique:alternatifs,nama_bank'
        ]);

        DB::table('alternatifs')->insert([
            'nama_bank' => $request->nama_bank,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Alternatif bank berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        DB::table('alternatifs')->where('id', $id)->delete();
        return back()->with('success', 'Alternatif berhasil dihapus!');
    }

    public function update(Request $request, $id)
    {
        DB::table('alternatifs')->where('id', $id)->update([
            'nama_bank' => $request->nama_bank,
            'updated_at' => now(),
        ]);
        return back()->with('success', 'Nama Bank diperbarui!');
    }
}
