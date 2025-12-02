<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Major;

class MajorTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $majors = [
            [
                'name' => 'Akuntansi Dan Keuangan Lembaga',
                'created_at' => now()
            ],
            [
                'name' => 'Otomatisasi Tata Kelola Dan Perkantoran',
                'created_at' => now()
            ],
            [
                'name' => 'Rekayasa Perangkat Lunak',
                'created_at' => now()
            ],
            [
                'name' => 'Teknik Instalasi Tenaga Listrik',
                'created_at' => now()
            ],
            [
                'name' => 'Teknik Bisnis Dan Sepeda Motor',
                'created_at' => now()
            ],
            [
                'name' => 'Teknik Kendaraan Ringan Dan Otomotif',
                'created_at' => now()
            ]
        ];

        Major::insert($majors);
    }
}
