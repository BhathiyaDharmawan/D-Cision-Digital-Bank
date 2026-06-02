<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AhpService;
use App\Services\TopsisService;
use App\Services\MarcosService;
use App\Models\Alternatif;
use App\Models\SubKriteria;
use App\Models\Kriteria;

class SpkController extends Controller
{
    protected $ahp, $topsis, $marcos;

    public function __construct(AhpService $ahp, TopsisService $topsis, MarcosService $marcos)
    {
        $this->ahp = $ahp;
        $this->topsis = $topsis;
        $this->marcos = $marcos;
    }

    public function compare()
    {
        // --- 1. PROSES AHP: HITUNG BOBOT KRITERIA UTAMA ---
        // Matriks 3x3: UX, Performa, Laporan Keuangan
        $matrixUtama = [
            [1,    3,    5],   // UX vs (UX, Performa, Keuangan)
            [0.33, 1,    3],   // Performa vs ...
            [0.2,  0.33, 1]    // Keuangan vs ...
        ];
        $ahpUtama = $this->ahp->calculateWeights($matrixUtama);
        $wUtama = $ahpUtama['weights']; // [W_UX, W_Performa, W_Keuangan]

        // --- 2. PROSES AHP: HITUNG BOBOT LOKAL SUB-KRITERIA ---
        // Simulasi Matriks Perbandingan Berpasangan untuk tiap kelompok sub-kriteria
        $matrixSubUX = array_fill(0, 5, array_fill(0, 5, 1)); // 5 Sub-UX
        $matrixSubPerforma = array_fill(0, 5, array_fill(0, 5, 1)); // 5 Sub-Performa
        $matrixSubKeuangan = array_fill(0, 4, array_fill(0, 4, 1)); // 4 Sub-Keuangan

        $ahpSubUX = $this->ahp->calculateWeights($matrixSubUX);
        $ahpSubPerforma = $this->ahp->calculateWeights($matrixSubPerforma);
        $ahpSubKeuangan = $this->ahp->calculateWeights($matrixSubKeuangan);

        // --- 3. HITUNG BOBOT GLOBAL (W_Kriteria * W_Sub_Lokal) ---
        // Sesuai kaidah Hierarki AHP
        $globalWeights = [];
        
        // Gabungkan semua bobot global ke dalam satu array urut (Total 14 Sub-Kriteria)
        foreach($ahpSubUX['weights'] as $wLokal) {
            $globalWeights[] = $wUtama[0] * $wLokal;
        }
        foreach($ahpSubPerforma['weights'] as $wLokal) {
            $globalWeights[] = $wUtama[1] * $wLokal;
        }
        foreach($ahpSubKeuangan['weights'] as $wLokal) {
            $globalWeights[] = $wUtama[2] * $wLokal;
        }

        // --- 4. DATA ALTERNATIF & MATRIKS KEPUTUSAN ---
        $banks = Alternatif::all();
        $subKriterias = SubKriteria::all();
        $types = $subKriterias->pluck('jenis')->toArray(); // Ambil 'benefit'/'cost' dari DB

        // Simulasi Matriks Keputusan: 17 Bank x 14 Sub-Kriteria
        // Dalam implementasi nyata, ini diambil dari tabel 'penilaians'
        $decisionMatrix = [];
        foreach ($banks as $i => $bank) {
            foreach ($subKriterias as $j => $sub) {
                $decisionMatrix[$i][$j] = rand(1, 100); // Simulasi nilai performa riil
            }
        }

        // --- 5. EKSEKUSI TOPSIS & MARCOS MENGGUNAKAN BOBOT GLOBAL ---
        $topsisScores = $this->topsis->calculate($decisionMatrix, $globalWeights, $types);
        $marcosScores = $this->marcos->calculate($decisionMatrix, $globalWeights, $types);

        // --- 6. FORMAT HASIL UNTUK VIEW ---
        $comparison = [];
        foreach ($banks as $index => $bank) {
            $comparison[] = [
                'nama_bank' => $bank->nama_bank,
                'skor_topsis' => round($topsisScores[$index], 4),
                'skor_marcos' => round($marcosScores[$index], 4),
            ];
        }

        // Urutkan berdasarkan TOPSIS tertinggi (default ranking)
        usort($comparison, fn($a, $b) => $b['skor_topsis'] <=> $a['skor_topsis']);

        return view('dashboard', [
            'hasil_ranking' => $comparison,
            'bobot_utama' => $wUtama,
            'bobot_global' => $globalWeights,
            'sub_kriterias' => $subKriterias
        ]);
    }
}