<?php

namespace App\Services;

class AhpService
{
    public function calculateWeights($matrix)
    {
        $n = count($matrix);
        if ($n === 0) return ['weights' => [], 'cr' => 0, 'is_consistent' => true];
        $columnSums = array_fill(0, $n, 0.0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $columnSums[$j] += (float)$matrix[$i][$j];
            }
        }
        $weights = [];
        for ($i = 0; $i < $n; $i++) {
            $rowSum = 0.0;
            for ($j = 0; $j < $n; $j++) {
                if ($columnSums[$j] > 0) {
                    $rowSum += ((float)$matrix[$i][$j] / $columnSums[$j]);
                }
            }
            $weights[] = $rowSum / $n;
        }
        $cr = $this->calculateConsistency($matrix, $weights, $n);

        return [
            'weights' => $weights,
            'cr' => $cr,
            'is_consistent' => $cr <= 0.1001
        ];
    }

    private function calculateConsistency($matrix, $weights, $n)
    {
        if ($n <= 2) return 0.0;
        $weightedSumVector = [];
        for ($i = 0; $i < $n; $i++) {
            $sum = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $sum += ((float)$matrix[$i][$j] * (float)$weights[$j]);
            }
            $weightedSumVector[] = $sum;
        }
        $lambdaMax = 0.0;
        for ($i = 0; $i < $n; $i++) {
            if ($weights[$i] > 0) {
                $lambdaMax += ($weightedSumVector[$i] / $weights[$i]);
            }
        }
        $lambdaMax = $lambdaMax / $n;
        $ci = ($lambdaMax - $n) / ($n - 1);
        $riTable = [1 => 0.0, 2 => 0.0, 3 => 0.5245, 4 => 0.8815, 5 => 1.1086, 6 => 1.2479, 7 => 1.3417, 8 => 1.4056];
        $ri = $riTable[$n] ?? 1.45;

        return ($ri > 0) ? ($ci / $ri) : 0.0;
    }
}