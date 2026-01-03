<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('branches')->insert([
            'name' => 'Cabang Pusat',
            'code' => 'PST',
            'address' => 'Kantor Pusat',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}