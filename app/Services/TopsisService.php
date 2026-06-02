<?php

namespace App\Services;

class TopsisService
{
    /**
     * $matrix: Data nilai 17 bank terhadap 14 sub-kriteria
     * $weights: Bobot hasil AHP (total harus 1)
     * $types: Jenis kriteria ['benefit', 'cost', ...]
     */
    public function calculate($matrix, $weights, $types)
    {
        $rows = count($matrix); // 17 Bank
        $cols = count($matrix[0]); // 14 Sub-Kriteria

        // 1. Normalisasi Matriks (R)
        $normalizedMatrix = [];
        for ($j = 0; $j < $cols; $j++) {
            $sumSq = 0;
            for ($i = 0; $i < $rows; $i++) {
                $sumSq += pow($matrix[$i][$j], 2);
            }
            $divider = sqrt($sumSq);
            
            for ($i = 0; $i < $rows; $i++) {
                $normalizedMatrix[$i][$j] = $matrix[$i][$j] / ($divider ?: 1);
            }
        }

        // 2. Matriks Normalisasi Terbobot (V)
        $weightedMatrix = [];
        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                $weightedMatrix[$i][$j] = $normalizedMatrix[$i][$j] * $weights[$j];
            }
        }

        // 3. Menentukan Solusi Ideal Positif (A+) dan Negatif (A-)
        $idealPos = [];
        $idealNeg = [];
        for ($j = 0; $j < $cols; $j++) {
            $column = array_column($weightedMatrix, $j);
            if ($types[$j] == 'benefit') {
                $idealPos[$j] = max($column);
                $idealNeg[$j] = min($column);
            } else {
                $idealPos[$j] = min($column);
                $idealNeg[$j] = max($column);
            }
        }

        // 4. Menghitung Jarak Solusi (D+ dan D-) & Kedekatan Relatif (V)
        $results = [];
        for ($i = 0; $i < $rows; $i++) {
            $dPos = 0;
            $dNeg = 0;
            for ($j = 0; $j < $cols; $j++) {
                $dPos += pow($weightedMatrix[$i][$j] - $idealPos[$j], 2);
                $dNeg += pow($weightedMatrix[$i][$j] - $idealNeg[$j], 2);
            }
            $dPos = sqrt($dPos);
            $dNeg = sqrt($dNeg);
            
            // Skor Akhir (Preferensi)
            $results[$i] = $dNeg / (($dPos + $dNeg) ?: 1);
        }

        return $results;
    }
}