<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DistributorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('distributor')->insert([
            [
                'id' => 1,
                'dtb_name' => 'Disney',
            ],
            [
                'id' => 2,
                'dtb_name' => 'Fox',
            ],
            [
                'id' => 3,
                'dtb_name' => 'Universal',
            ],
     ]);
 }
}