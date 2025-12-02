<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Rombel;

class RombelTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rombels = [
            [
                'number' => 1,
                'created_at' => now()
            ],
            [
                'number' => 2,
                'created_at' => now()
            ],
            [
                'number' => 3,
                'created_at' => now()
            ],
            [
                'number' => 4,
                'created_at' => now()
            ]
        ];

        Rombel::insert($rombels);
    }
}
