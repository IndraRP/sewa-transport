<?php

namespace Database\Seeders;

use App\Models\Motor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class MotorSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        $merk = ['Honda', 'Yamaha', 'Suzuki', 'Kawasaki', 'Vespa'];

        for ($i = 0; $i < 10; $i++) {
            Motor::create([
                'nama_motor' => $faker->word() . ' ' . $faker->randomNumber(3),
                'merk' => $faker->randomElement($merk),
                'deskripsi' => $faker->sentence(10),
                'status' => $faker->randomElement(['masih', 'habis']),
                'stok' => $faker->numberBetween(1, 10),
                'gambar' => null, // bisa diisi nanti
                'harga' => $faker->numberBetween(10000000, 35000000), // 10 - 35 jt
            ]);
        }
    }
}
