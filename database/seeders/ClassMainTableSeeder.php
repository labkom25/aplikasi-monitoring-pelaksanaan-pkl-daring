<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\ClassMain;

class ClassMainTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $classMains = [
            [
                'name' => 'X',
                'created_at' => now()
            ],
            [
                'name' => 'XI',
                'created_at' => now()
            ],
            [
                'name' => 'XII',
                'created_at' => now()
            ]
        ];

        ClassMain::insert($classMains);
    }
}
