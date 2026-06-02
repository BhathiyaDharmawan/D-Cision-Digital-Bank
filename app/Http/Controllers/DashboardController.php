<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil jumlah data dasar
        $count_kriteria = DB::table('kriterias')->count();
        $count_sub = DB::table('sub_kriterias')->count();
        $count_alternatif = DB::table('alternatifs')->count();

        // 2. Hitung bank yang sudah selesai dinilai (semua kriteria terisi)
        // Logika: Jumlah record di tabel penilaian dibagi jumlah sub-kriteria
        // Baris 19: Ubah nama variabelnya menjadi $count_penilaian
        $count_penilaian = DB::table('penilaians')->distinct('alternatif_id')->count('alternatif_id');

        // Baris 22: Ambil data bank terbaru
        $latest_banks = DB::table('alternatifs')->latest()->take(5)->get();

        // Baris 24: Sekarang variabel $count_penilaian sudah ada dan bisa dikenali
        return view('dashboard', compact(
            'count_kriteria',
            'count_sub',
            'count_alternatif',
            'count_penilaian', // Sekarang variabel ini sudah terdefinisi di atas
            'latest_banks'
        ));
    }
}
