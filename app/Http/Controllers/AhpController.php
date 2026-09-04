<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AhpService;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AhpController extends Controller
{
    protected $ahpService;

    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }
    public function checkConsistency(Request $request)
    {
        $ratios = $request->input('ratio');
        $groupId = $request->input('group_id');

        if (!$ratios || !isset($ratios[$groupId])) {
            return response()->json(['cr' => 0, 'is_consistent' => true]);
        }

        try {
            $matrix = $this->buildMatrixFromPairs($ratios[$groupId]);
            $calculated = $this->ahpService->calculateWeights($matrix);

            return response()->json([
                'cr' => round($calculated['cr'], 4),
                'is_consistent' => $calculated['is_consistent']
            ]);
        } catch (\Exception $e) {
            return response()->json(['cr' => 0, 'is_consistent' => false, 'error' => $e->getMessage()], 422);
        }
    }

    public function showForm()
    {
        $userId = Auth::id();
        $sudahAdaBobot = DB::table('user_weights')->where('user_id', $userId)->exists();
        $kriteriaUtama = Kriteria::orderBy('id', 'asc')->get();
        if ($sudahAdaBobot) {
            foreach ($kriteriaUtama as $k) {
                $totalBobotInduk = DB::table('user_weights')
                    ->join('sub_kriterias', 'user_weights.sub_kriteria_id', '=', 'sub_kriterias.id')
                    ->where('user_weights.user_id', $userId)
                    ->where('sub_kriterias.kriteria_id', $k->id)
                    ->sum('weight');
                $k->bobot_global = $totalBobotInduk;
            }
        }
        $semuaSub = SubKriteria::with('kriteria')
            ->leftJoin('user_weights', function ($join) use ($userId) {
                $join->on('sub_kriterias.id', '=', 'user_weights.sub_kriteria_id')
                    ->where('user_weights.user_id', '=', $userId);
            })
            ->select('sub_kriterias.*', 'user_weights.weight as user_weight')
            ->orderBy('sub_kriterias.id', 'asc')
            ->get();

        $pairsUtama = $this->generatePairs($kriteriaUtama);

        $groups = [];
        foreach ($kriteriaUtama as $k) {
            $subs = SubKriteria::where('kriteria_id', $k->id)->orderBy('id', 'asc')->get();
            if ($subs->count() > 1) {
                $groups[] = [
                    'id' => 'grup_' . $k->id,
                    'label' => "Sub-Kriteria {$k->nama_kriteria}",
                    'pairs' => $this->generatePairs($subs)
                ];
            }
        }

        return view('input_ahp', compact('sudahAdaBobot', 'kriteriaUtama', 'semuaSub', 'pairsUtama', 'groups'));
    }
    public function processForm(Request $request)
    {
        $allRatios = $request->input('ratio');
        $userId = Auth::id();
        $results = [];

        if (!$allRatios) {
            return response()->json(['error' => 'Data tidak ditemukan.'], 422);
        }

        try {
            DB::beginTransaction();
            foreach ($allRatios as $groupId => $pairs) {
                $matrix = $this->buildMatrixFromPairs($pairs);
                $calculated = $this->ahpService->calculateWeights($matrix);

                if (!$calculated['is_consistent']) {
                    throw new \Exception("Grup " . strtoupper($groupId) . " tidak konsisten.");
                }
                $results[$groupId] = $calculated;
            }
            DB::table('user_weights')->where('user_id', $userId)->delete();
            $bobotUtama = $results['utama']['weights'];
            $kriterias = Kriteria::orderBy('id', 'asc')->get();

            foreach ($kriterias as $indexK => $k) {
                $wInduk = $bobotUtama[$indexK] ?? 0;
                $keyGrup = 'grup_' . $k->id;
                $subs = SubKriteria::where('kriteria_id', $k->id)->orderBy('id', 'asc')->get();

                if ($subs->count() > 1 && isset($results[$keyGrup])) {
                    $bobotLokalSubs = $results[$keyGrup]['weights'];
                    foreach ($subs as $indexS => $sub) {
                        DB::table('user_weights')->insert([
                            'user_id' => $userId,
                            'sub_kriteria_id' => $sub->id,
                            'weight' => $wInduk * ($bobotLokalSubs[$indexS] ?? 0),
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }
                } else {
                    foreach ($subs as $sub) {
                        DB::table('user_weights')->insert([
                            'user_id' => $userId,
                            'sub_kriteria_id' => $sub->id,
                            'weight' => $wInduk,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Bobot AHP berhasil dihitung dan diperbarui secara global!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    private function buildMatrixFromPairs($pairs)
    {
        $ids = [];
        foreach ($pairs as $idA => $targets) {
            $ids[] = (int)$idA;
            foreach ($targets as $idB => $val) {
                $ids[] = (int)$idB;
            }
        }
        $uniqueIds = array_values(array_unique($ids));
        sort($uniqueIds);

        $n = count($uniqueIds);
        $idMap = array_flip($uniqueIds);
        $matrix = array_fill(0, $n, array_fill(0, $n, 1.0));
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i == $j) continue;

                $idI = $uniqueIds[$i];
                $idJ = $uniqueIds[$j];
                if (isset($pairs[$idI][$idJ])) {
                    $val = (float)$pairs[$idI][$idJ];
                    $matrix[$i][$j] = $val;
                    $matrix[$j][$i] = 1.0 / $val;
                }
                else if (isset($pairs[$idJ][$idI])) {
                    $val = (float)$pairs[$idJ][$idI];
                    $matrix[$j][$i] = $val;
                    $matrix[$i][$j] = 1.0 / $val;
                }
            }
        }
        return $matrix;
    }

    private function generatePairs($items)
    {
        $pairs = [];
        $count = count($items);
        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $pairs[] = [
                    'id_a'   => $items[$i]->id,
                    'name_a' => $items[$i]->nama_kriteria ?? $items[$i]->nama_sub,
                    'id_b'   => $items[$j]->id,
                    'name_b' => $items[$j]->nama_kriteria ?? $items[$j]->nama_sub,
                ];
            }
        }
        return $pairs;
    }
}
