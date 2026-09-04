<?php

namespace App\Services;

class MarcosService
{
    public function calculate($matrix, $weights, $types)
    {
        $rows = count($matrix);
        $cols = count($matrix[0]);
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
        $normalizedMatrix = [];
        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                $normalizedMatrix[$i][$j] = ($types[$j] == 'benefit') 
                    ? $matrix[$i][$j] / $ai[$j] 
                    : $ai[$j] / $matrix[$i][$j];
            }
        }
        $weightedMatrix = [];
        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                $weightedMatrix[$i][$j] = $normalizedMatrix[$i][$j] * $weights[$j];
            }
        }
        $s = [];
        for ($i = 0; $i < $rows; $i++) {
            $s[$i] = array_sum($weightedMatrix[$i]);
        }
        $s_ai = array_sum($weights);
        $s_aai = 0;
        foreach($weights as $j => $w) {
            $s_aai += ($types[$j] == 'benefit' ? $aai[$j]/$ai[$j] : $ai[$j]/$aai[$j]) * $w;
        }
        $results = [];
        for ($i = 0; $i < $rows; $i++) {
            $k_plus = $s[$i] / $s_ai;
            $k_minus = $s[$i] / $s_aai;
            $f_k_plus = $k_minus / ($k_plus + $k_minus);
            $f_k_minus = $k_plus / ($k_plus + $k_minus);
            $results[$i] = ($k_plus + $k_minus) / 2 * ($f_k_plus + $f_k_minus);
        }

        return $results;
    }
}