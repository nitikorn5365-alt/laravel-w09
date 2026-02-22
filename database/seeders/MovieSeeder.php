<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('movie')->insert([
            [
                'id' => 1,
                'mov_name_th' => 'Avatar',
                'mov_year' => 2012,
                'mov_budget' => 100,
                'mov_income' => 200,
                'mov_dtc_id' => 1,
            ],
            [
                'id' => 2,
                'mov_name_th' => 'Avenger Infinity War',
                'mov_year' => 2018,
                'mov_budget' => 150,
                'mov_income' => 400,
                'mov_dtc_id' => 1,
            ],
            [
                'id' => 3,
                'mov_name_th' => 'Avenger Endgame',
                'mov_year' => 2019,
                'mov_budget' => 200,
                'mov_income' => 800,
                'mov_dtc_id' => 1,
            ],
        ]);
    }
}
