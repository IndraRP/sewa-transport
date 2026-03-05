<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    public function run()
    {
        $data = [];

        for ($i = 1; $i <= 5; $i++) {
            $tanggalSewa = Carbon::now()->subDays(rand(1, 10));
            $tanggalKembali = (clone $tanggalSewa)->addDays(rand(1, 3));

            $data[] = [
                'user_id' => rand(1, 3),
                'motor_id' => rand(1, 3),
                'nama_penyewa' => 'Penyewa ' . $i,
                'no_ktp' => '320' . rand(1000000000, 9999999999),

                'tanggal_sewa' => $tanggalSewa->format('Y-m-d'),
                'jam_sewa' => sprintf('%02d:%02d:00', rand(8, 18), rand(0, 59)),

                'tanggal_kembali' => $tanggalKembali->format('Y-m-d'),
                'jam_kembali' => sprintf('%02d:%02d:00', rand(8, 18), rand(0, 59)),

                'total_biaya' => rand(50000, 200000),
                'status' => ['pending', 'selesai', 'dibatalkan'][rand(0, 2)],

                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('transactions')->insert($data);
    }
}
