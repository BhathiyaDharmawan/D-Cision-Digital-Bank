<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpkSeeder extends Seeder
{
    public function run()
    {
        // 1. Bersihkan Data Lama
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('penilaians')->truncate();
        DB::table('alternatifs')->truncate();
        DB::table('kriterias')->truncate();
        DB::table('sub_kriterias')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Data Alternatif (17 Bank)
        $banks = [
            'Line Bank', 'Bank Jago', 'Aladin', 'UOB TMRW Indonesia', 'Seabank', 
            'Jenius', 'Blu by BCA Digital', 'Raya - Digital Bank', 'MotionBank', 
            'Neobank', 'Capital Flex', 'Digibank', 'Krom Bank', 'Superbank', 
            'Bank Saqu', 'Allo Bank', 'HiBank'
        ];
        foreach ($banks as $b) {
            DB::table('alternatifs')->insert(['nama_bank' => $b]);
        }

        // 3. Data Kriteria & Sub-Kriteria (Disesuaikan urutan K1, K2, K3)
        $kriteriaData = [
            'Performa Aplikasi' => [ // K1
                'subs' => ['Ukuran file', 'Total Rating', 'User rated', 'Total Install', 'Release date'],
                'jenis' => ['cost', 'benefit', 'benefit', 'benefit', 'benefit']
            ],
            'Laporan Keuangan' => [ // K2
                'subs' => ['Giro', 'Tabungan', 'Deposito', 'Laba Bersih'],
                'jenis' => 'benefit'
            ],
            'UX' => [ // K3
                'subs' => ['Happiness', 'Engagement', 'Adoption', 'Retention', 'Task Success'],
                'jenis' => 'benefit'
            ],
        ];

        foreach ($kriteriaData as $krit => $detail) {
            $idKrit = DB::table('kriterias')->insertGetId([
                'nama_kriteria' => $krit,
                'bobot_global' => 0 // Akan diupdate via AHP
            ]);
            foreach ($detail['subs'] as $index => $sub) {
                DB::table('sub_kriterias')->insert([
                    'kriteria_id' => $idKrit,
                    'nama_sub' => $sub,
                    'jenis' => is_array($detail['jenis']) ? $detail['jenis'][$index] : $detail['jenis'],
                    'bobot_local' => 0 // Akan diupdate via AHP
                ]);
            }
        }

        // 4. DATA OBJEKTIF (Disesuaikan urutan: K1_subs, K2_subs, K3_subs)
        // Format Baris: [Size, Rating, UserRated, Install, RelDate, Giro, Tab, Depo, Laba, Happy, Engage, Adopt, Retent, Task]
        $dataObjektif = [
            [51, 3.12, 26482, 4127684, 2021, 9108419, 1619459, 16201040, 519430, 3.63, 3.40, 3.60, 3.20, 3.71], // Line Bank
            [72, 4.50, 195249, 14224225, 2021, 990303, 1087125, 4629116, 128518, 4.33, 4.16, 4.35, 4.12, 4.00],  // Bank Jago
            [26, 4.22, 40223, 5204447, 2022, 678, 665213, 4744140, -73727, 3.46, 3.80, 3.63, 3.40, 3.93],       // Aladin
            [116, 4.37, 51456, 2968246, 2020, 32135, 35076, 49701, 406240, 3.43, 3.40, 3.75, 3.40, 3.83],       // UOB TMRW
            [88, 4.87, 1937756, 25478632, 2021, 7646091, 10658970, 8348328, 378769, 4.23, 3.92, 4.15, 3.84, 4.37], // Seabank
            [66, 3.31, 202007, 12784553, 2016, 25586525, 16909498, 67926531, 2230270, 3.97, 4.00, 4.15, 3.80, 4.17], // Jenius
            [129, 4.53, 108244, 4268444, 2021, 4680, 5542457, 6182903, 107972, 3.43, 4.04, 3.85, 3.45, 3.94],   // Blu
            [59, 4.38, 9954, 1408317, 2022, 9160, 39341, 359965, 39084, 3.83, 3.80, 3.88, 3.45, 3.93],         // Raya
            [27, 3.57, 11683, 1219611, 2020, 1123635, 1855261, 11451750, 74850, 3.97, 3.68, 3.95, 3.76, 3.89], // Motion
            [49, 3.36, 279555, 30989349, 2021, 514834, 3095982, 9452976, 37483, 3.88, 3.95, 4.00, 3.90, 4.21], // Neobank
            [30, 3.79, 179, 33512, 2024, 2012703, 3508919, 7050639, 220838, 3.08, 3.35, 3.31, 3.10, 3.64],     // Capital Flex
            [81, 4.42, 90576, 3227431, 2016, 16237212, 5055926, 29382955, 1488080, 3.83, 3.55, 3.75, 3.85, 3.82], // Digibank
            [14, 4.82, 20358, 913111, 2023, 12176, 496140, 2650460, 124060, 3.87, 3.48, 3.85, 3.72, 3.91],     // Krom
            [23, 4.40, 26446, 3355124, 2024, 113672, 1258347, 3570807, -384957, 3.40, 3.56, 3.60, 3.28, 3.63], // Superbank
            [93, 4.70, 57681, 4407612, 2023, 561701, 634614, 5211170, -334719, 3.93, 3.72, 3.95, 3.56, 3.66],  // Bank Saqu
            [51, 3.98, 52904, 9939041, 2022, 85336, 693272, 5316510, 467106, 3.87, 3.80, 4.05, 3.84, 3.91],    // Allo Bank
            [46, 4.91, 1813, 104742, 2025, 4426221, 839852, 7377070, 131797, 3.00, 3.10, 3.06, 2.95, 3.36],    // HiBank
        ];

        $allBanks = DB::table('alternatifs')->get();
        $allSubs = DB::table('sub_kriterias')->orderBy('id', 'asc')->get();

        foreach ($allBanks as $i => $bank) {
            foreach ($allSubs as $j => $sub) {
                DB::table('penilaians')->insert([
                    'alternatif_id' => $bank->id,
                    'sub_kriteria_id' => $sub->id,
                    'nilai' => $dataObjektif[$i][$j],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}