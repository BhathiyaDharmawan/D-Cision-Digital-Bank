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
        $matrixUtama = [
            [1,    3,    5],
            [0.33, 1,    3],
            [0.2,  0.33, 1]
        ];
        $ahpUtama = $this->ahp->calculateWeights($matrixUtama);
        $wUtama = $ahpUtama['weights'];
        $matrixSubUX = array_fill(0, 5, array_fill(0, 5, 1));
        $matrixSubPerforma = array_fill(0, 5, array_fill(0, 5, 1)); 
        $matrixSubKeuangan = array_fill(0, 4, array_fill(0, 4, 1)); 

        $ahpSubUX = $this->ahp->calculateWeights($matrixSubUX);
        $ahpSubPerforma = $this->ahp->calculateWeights($matrixSubPerforma);
        $ahpSubKeuangan = $this->ahp->calculateWeights($matrixSubKeuangan);
        $globalWeights = [];
        foreach($ahpSubUX['weights'] as $wLokal) {
            $globalWeights[] = $wUtama[0] * $wLokal;
        }
        foreach($ahpSubPerforma['weights'] as $wLokal) {
            $globalWeights[] = $wUtama[1] * $wLokal;
        }
        foreach($ahpSubKeuangan['weights'] as $wLokal) {
            $globalWeights[] = $wUtama[2] * $wLokal;
        }
        $banks = Alternatif::all();
        $subKriterias = SubKriteria::all();
        $types = $subKriterias->pluck('jenis')->toArray();
        $decisionMatrix = [];
        foreach ($banks as $i => $bank) {
            foreach ($subKriterias as $j => $sub) {
                $decisionMatrix[$i][$j] = rand(1, 100);
            }
        }
        $topsisScores = $this->topsis->calculate($decisionMatrix, $globalWeights, $types);
        $marcosScores = $this->marcos->calculate($decisionMatrix, $globalWeights, $types);
        $comparison = [];
        foreach ($banks as $index => $bank) {
            $comparison[] = [
                'nama_bank' => $bank->nama_bank,
                'skor_topsis' => round($topsisScores[$index], 4),
                'skor_marcos' => round($marcosScores[$index], 4),
            ];
        }
        usort($comparison, fn($a, $b) => $b['skor_topsis'] <=> $a['skor_topsis']);

        return view('dashboard', [
            'hasil_ranking' => $comparison,
            'bobot_utama' => $wUtama,
            'bobot_global' => $globalWeights,
            'sub_kriterias' => $subKriterias
        ]);
    }
}