<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alternatif;
use App\Models\SubKriteria;
use App\Models\Penilaian;
use App\Exports\PerbandinganExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AnalisisController extends Controller
{
    /**
     * Menampilkan Halaman Hasil Analisis
     */
    public function index()
    {
        $finalComparison = $this->runFullMcdmProcess();

        // Jika user belum mengisi AHP (bobot tidak ditemukan)
        if (empty($finalComparison)) {
            return redirect()->route('ahp.form')->with('error', 'Silakan isi penilaian AHP terlebih dahulu untuk melihat hasil analisis Anda.');
        }

        return view('hasil_akhir', compact('finalComparison'));
    }

    /**
     * Export Hasil ke Excel
     */
    public function export()
    {
        $finalComparison = $this->runFullMcdmProcess();

        if (empty($finalComparison)) {
            return back()->with('error', 'Tidak ada data untuk diexport. Silakan isi AHP terlebih dahulu.');
        }

        return Excel::download(new PerbandinganExport($finalComparison), 'Laporan_Perbandingan_SPK.xlsx');
    }

    /**
     * FUNGSI INTI: Menjalankan seluruh proses perhitungan
     */
    private function runFullMcdmProcess()
    {
        // 1. Ambil Data Dasar
        $alternatifs = Alternatif::orderBy('id')->get();
        $subKriterias = SubKriteria::orderBy('id')->get();
        $penilaians = Penilaian::all();
        $userId = Auth::id();

        // 2. Ambil Bobot Dinamis dari Hasil AHP User
        $userWeights = DB::table('user_weights')
            ->where('user_id', $userId)
            ->pluck('weight', 'sub_kriteria_id')
            ->toArray();

        // Cek jika user belum melakukan proses AHP
        if (count($userWeights) == 0) {
            return [];
        }

        // 3. Jalankan Perhitungan TOPSIS & MARCOS
        $topsisData = $this->calculateTopsis($alternatifs, $subKriterias, $penilaians, $userWeights);
        $marcosData = $this->calculateMarcos($alternatifs, $subKriterias, $penilaians, $userWeights);

        // 4. Gabungkan Hasil untuk Perbandingan
        $finalComparison = [];
        foreach ($alternatifs as $a) {
            $t = collect($topsisData)->where('nama_bank', $a->nama_bank)->first();
            $m = collect($marcosData)->where('nama_bank', $a->nama_bank)->first();

            $finalComparison[] = [
                'nama_bank'   => $a->nama_bank,
                'skor_topsis' => $t['skor'] ?? 0,
                'rank_topsis' => $t['rank'] ?? 0,
                'skor_marcos' => $m['skor'] ?? 0,
                'rank_marcos' => $m['rank'] ?? 0,
                'selisih'     => abs(($t['rank'] ?? 0) - ($m['rank'] ?? 0))
            ];
        }

        // Urutkan berdasarkan Ranking TOPSIS (Default)
        usort($finalComparison, fn($a, $b) => $a['rank_topsis'] <=> $b['rank_topsis']);

        return $finalComparison;
    }

    /**
     * LOGIKA TOPSIS
     */
    private function calculateTopsis($alternatifs, $subKriterias, $penilaians, $userWeights)
    {
        $matrixX = [];
        foreach ($alternatifs as $a) {
            foreach ($subKriterias as $s) {
                $nilai = $penilaians->where('alternatif_id', $a->id)->where('sub_kriteria_id', $s->id)->first()->nilai ?? 0;
                $matrixX[$a->id][$s->id] = (float)$nilai;
            }
        }

        // Normalisasi Euclidean
        $divider = [];
        foreach ($subKriterias as $s) {
            $sumSq = 0;
            foreach ($alternatifs as $a) {
                $sumSq += pow($matrixX[$a->id][$s->id], 2);
            }
            $divider[$s->id] = sqrt($sumSq);
        }

        $matrixY = [];
        foreach ($alternatifs as $a) {
            foreach ($subKriterias as $s) {
                $norm = ($divider[$s->id] > 0) ? ($matrixX[$a->id][$s->id] / $divider[$s->id]) : 0;
                $matrixY[$a->id][$s->id] = $norm * ($userWeights[$s->id] ?? 0);
            }
        }

        // Solusi Ideal
        $aplus = [];
        $aminus = [];
        foreach ($subKriterias as $s) {
            $colY = array_column($matrixY, $s->id);
            if (strtolower($s->jenis) == 'cost') {
                $aplus[$s->id] = min($colY);
                $aminus[$s->id] = max($colY);
            } else {
                $aplus[$s->id] = max($colY);
                $aminus[$s->id] = min($colY);
            }
        }

        $res = [];
        foreach ($alternatifs as $a) {
            $dplus = 0;
            $dminus = 0;
            foreach ($subKriterias as $s) {
                $dplus += pow($matrixY[$a->id][$s->id] - $aplus[$s->id], 2);
                $dminus += pow($matrixY[$a->id][$s->id] - $aminus[$s->id], 2);
            }
            $v = (sqrt($dminus) + sqrt($dplus) > 0) ? (sqrt($dminus) / (sqrt($dminus) + sqrt($dplus))) : 0;
            $res[] = ['nama_bank' => $a->nama_bank, 'skor' => $v];
        }

        usort($res, fn($a, $b) => $b['skor'] <=> $a['skor']);
        foreach ($res as $i => &$item) {
            $item['rank'] = $i + 1;
        }
        return $res;
    }

    /**
     * LOGIKA MARCOS (Sinkron dengan Excel)
     */
    private function calculateMarcos($alternatifs, $subKriterias, $penilaians, $userWeights)
    {
        // 1. Matriks X (Data Riil)
        $matrixX = [];
        foreach ($alternatifs as $a) {
            foreach ($subKriterias as $s) {
                $nilai = $penilaians->where('alternatif_id', $a->id)
                    ->where('sub_kriteria_id', $s->id)
                    ->first()->nilai ?? 0;
                $matrixX[$a->id][$s->id] = (float)$nilai;
            }
        }

        // 2. Mencari AI dan AAI Riil
        $ai_riil = [];
        $aai_riil = [];
        foreach ($subKriterias as $s) {
            $col = array_column($matrixX, $s->id);
            if (strtolower($s->jenis) == 'cost') {
                $ai_riil[$s->id] = min($col);
                $aai_riil[$s->id] = max($col);
            } else {
                $ai_riil[$s->id] = max($col);
                $aai_riil[$s->id] = min($col);
            }
        }

        // 3. Tahap N (Normalisasi)
        $matrixN = [];
        foreach ($alternatifs as $a) {
            foreach ($subKriterias as $s) {
                if (strtolower($s->jenis) == 'benefit') {
                    $n = $matrixX[$a->id][$s->id] / ($ai_riil[$s->id] ?: 1);
                } else {
                    $n = $aai_riil[$s->id] / ($matrixX[$a->id][$s->id] ?: 1);
                }
                $matrixN[$a->id][$s->id] = $n;
            }
        }

        // 4. Tahap V (Normalisasi Terbobot)
        $matrixV = [];
        foreach ($alternatifs as $a) {
            foreach ($subKriterias as $s) {
                $w = $userWeights[$s->id] ?? 0;
                $matrixV[$a->id][$s->id] = $matrixN[$a->id][$s->id] * (float)$w;
            }
        }

        // 5. Mencari VAI dan VAAI
        $vai = [];
        $vaai = [];
        foreach ($subKriterias as $s) {
            $colV = array_column($matrixV, $s->id);
            if (strtolower($s->jenis) == 'cost') {
                $vai[$s->id] = min($colV);
                $vaai[$s->id] = max($colV);
            } else {
                $vai[$s->id] = max($colV);
                $vaai[$s->id] = min($colV);
            }
        }

        // 6. Tahap S, SAI, SAAI
        $si = [];
        foreach ($alternatifs as $a) {
            $si[$a->id] = array_sum($matrixV[$a->id]);
        }

        $s_ai = array_sum($vai);
        $s_aai = array_sum($vaai);

        // 7. Tahap Perhitungan Final
        $res = [];
        foreach ($alternatifs as $a) {
            $ki_plus = $si[$a->id] / ($s_ai ?: 1);
            $ki_minus = $si[$a->id] / ($s_aai ?: 1);

            $fk_plus = $ki_minus / (($ki_plus + $ki_minus) ?: 1);
            $fk_minus = $ki_plus / (($ki_plus + $ki_minus) ?: 1);

            $term_plus = $fk_plus > 0 ? (1 - $fk_plus) / $fk_plus : 0;
            $term_minus = $fk_minus > 0 ? (1 - $fk_minus) / $fk_minus : 0;

            $skor = ($ki_plus + $ki_minus) / (1 + $term_plus + $term_minus);

            $res[] = [
                'nama_bank' => $a->nama_bank,
                'skor' => $skor
            ];
        }

        usort($res, fn($a, $b) => $b['skor'] <=> $a['skor']);
        foreach ($res as $i => &$item) {
            $item['rank'] = $i + 1;
        }

        return $res;
    }
}