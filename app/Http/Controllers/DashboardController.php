<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $count_kriteria = DB::table('kriterias')->count();
        $count_sub = DB::table('sub_kriterias')->count();
        $count_alternatif = DB::table('alternatifs')->count();
        $count_penilaian = DB::table('penilaians')->distinct('alternatif_id')->count('alternatif_id');
        $latest_banks = DB::table('alternatifs')->latest()->take(5)->get();
        return view('dashboard', compact(
            'count_kriteria',
            'count_sub',
            'count_alternatif',
            'count_penilaian',
            'latest_banks'
        ));
    }
}
