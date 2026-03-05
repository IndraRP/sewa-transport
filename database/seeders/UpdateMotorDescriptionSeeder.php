<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateMotorDescriptionSeeder extends Seeder
{
    public function run(): void
    {
        $lorem = "Lorem ipsum, dolor sit amet consectetur adipisicing elit. Et provident, iure quisquam necessitatibus quas ipsam, numquam facilis mollitia distinctio doloribus, sequi quam delectus recusandae! Commodi neque iusto maxime provident sunt.";

        DB::table('motors')->update(['deskripsi' => $lorem]);
    }
}
