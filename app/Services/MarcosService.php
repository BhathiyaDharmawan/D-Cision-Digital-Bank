<?php

namespace App\Services;

class MarcosService
{
    public function calculate($matrix, $weights, $types)
    {
        $rows = count($matrix); // 17 Bank
        $cols = count($matrix[0]); // 14 Sub-Kriteria

        // 1. Tentukan Ideal (AI) dan Anti-Ideal (AAI)
        $ai = [];
        $aai = [];
        for ($j = 0; $j < $cols; $j++) {
            $column = array_column($matrix, $j);
            if ($types[$j] == 'benefit') {
                $ai[$j] = max($column);
                $aai[$j] = min($column);
            } else {
                $ai[$j] = min($column);
                $aai[$j] = max($column);
            }
        }

        // 2. Normalisasi Matriks (N)
        $normalizedMatrix = [];
        // Normalisasi untuk Alternatif Riil
        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                $normalizedMatrix[$i][$j] = ($types[$j] == 'benefit') 
                    ? $matrix[$i][$j] / $ai[$j] 
                    : $ai[$j] / $matrix[$i][$j];
            }
        }

        // 3. Matriks Terbobot (V)
        $weightedMatrix = [];
        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                $weightedMatrix[$i][$j] = $normalizedMatrix[$i][$j] * $weights[$j];
            }
        }

        // 4. Hitung Nilai S (Jumlah baris terbobot)
        $s = [];
        for ($i = 0; $i < $rows; $i++) {
            $s[$i] = array_sum($weightedMatrix[$i]);
        }

        // Hitung S_ai dan S_aai (untuk referensi)
        $s_ai = array_sum($weights); // Karena normalisasi AI adalah 1
        $s_aai = 0;
        foreach($weights as $j => $w) {
            $s_aai += ($types[$j] == 'benefit' ? $aai[$j]/$ai[$j] : $ai[$j]/$aai[$j]) * $w;
        }

        // 5. Hitung Utility Degree (K+ dan K-)
        $results = [];
        for ($i = 0; $i < $rows; $i++) {
            $k_plus = $s[$i] / $s_ai;
            $k_minus = $s[$i] / $s_aai;

            // 6. Fungsi Utilitas f(K)
            $f_k_plus = $k_minus / ($k_plus + $k_minus);
            $f_k_minus = $k_plus / ($k_plus + $k_minus);
            
            // Skor Akhir MARCOS (Ki)
            $results[$i] = ($k_plus + $k_minus) / 2 * ($f_k_plus + $f_k_minus);
        }

        return $results;
    }
}