<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\ClassRoom;

class ClassRoomTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $classRooms = [
            // Kelas 10 AKL
            [
                'class_main_id' => 1,
                'major_id' => 1,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 1,
                'rombel_id' => 2,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 1,
                'rombel_id' => 3,
                'created_at' => now()
            ],

            // Kelas 10 OTKP
            [
                'class_main_id' => 1,
                'major_id' => 2,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 2,
                'rombel_id' => 2,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 2,
                'rombel_id' => 3,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 2,
                'rombel_id' => 4,
                'created_at' => now()
            ],

            // Kelas 10 RPL
            [
                'class_main_id' => 1,
                'major_id' => 3,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 3,
                'rombel_id' => 2,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 3,
                'rombel_id' => 3,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 3,
                'rombel_id' => 4,
                'created_at' => now()
            ],

            // Kelas 10 TITL
            [
                'class_main_id' => 1,
                'major_id' => 4,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 4,
                'rombel_id' => 2,
                'created_at' => now()
            ],

            // Kelas 10 TBSM
            [
                'class_main_id' => 1,
                'major_id' => 5,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 5,
                'rombel_id' => 2,
                'created_at' => now()
            ],

            // Kelas 10 TKRO
            [
                'class_main_id' => 1,
                'major_id' => 6,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 6,
                'rombel_id' => 2,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 6,
                'rombel_id' => 3,
                'created_at' => now()
            ],
            [
                'class_main_id' => 1,
                'major_id' => 6,
                'rombel_id' => 4,
                'created_at' => now()
            ],

            // Kelas 11 AKL
            [
                'class_main_id' => 2,
                'major_id' => 1,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 1,
                'rombel_id' => 2,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 1,
                'rombel_id' => 3,
                'created_at' => now()
            ],

            // Kelas 11 OTKP
            [
                'class_main_id' => 2,
                'major_id' => 2,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 2,
                'rombel_id' => 2,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 2,
                'rombel_id' => 3,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 2,
                'rombel_id' => 4,
                'created_at' => now()
            ],

            // Kelas 11 RPL
            [
                'class_main_id' => 2,
                'major_id' => 3,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 3,
                'rombel_id' => 2,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 3,
                'rombel_id' => 3,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 3,
                'rombel_id' => 4,
                'created_at' => now()
            ],

            // Kelas 11 TITL
            [
                'class_main_id' => 2,
                'major_id' => 4,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 4,
                'rombel_id' => 2,
                'created_at' => now()
            ],

            // Kelas 11 TBSM
            [
                'class_main_id' => 2,
                'major_id' => 5,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 5,
                'rombel_id' => 2,
                'created_at' => now()
            ],

            // Kelas 11 TKRO
            [
                'class_main_id' => 2,
                'major_id' => 6,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 6,
                'rombel_id' => 2,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 6,
                'rombel_id' => 3,
                'created_at' => now()
            ],
            [
                'class_main_id' => 2,
                'major_id' => 6,
                'rombel_id' => 4,
                'created_at' => now()
            ],

            // Kelas 12 AKL
            [
                'class_main_id' => 3,
                'major_id' => 1,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 1,
                'rombel_id' => 2,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 1,
                'rombel_id' => 3,
                'created_at' => now()
            ],

            // Kelas 12 OTKP
            [
                'class_main_id' => 3,
                'major_id' => 2,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 2,
                'rombel_id' => 2,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 2,
                'rombel_id' => 3,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 2,
                'rombel_id' => 4,
                'created_at' => now()
            ],

            // Kelas 12 RPL
            [
                'class_main_id' => 3,
                'major_id' => 3,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 3,
                'rombel_id' => 2,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 3,
                'rombel_id' => 3,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 3,
                'rombel_id' => 4,
                'created_at' => now()
            ],

            // Kelas 12 TITL
            [
                'class_main_id' => 3,
                'major_id' => 4,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 4,
                'rombel_id' => 2,
                'created_at' => now()
            ],

            // Kelas 12 TBSM
            [
                'class_main_id' => 3,
                'major_id' => 5,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 5,
                'rombel_id' => 2,
                'created_at' => now()
            ],

            // Kelas 12 TKRO
            [
                'class_main_id' => 3,
                'major_id' => 6,
                'rombel_id' => 1,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 6,
                'rombel_id' => 2,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 6,
                'rombel_id' => 3,
                'created_at' => now()
            ],
            [
                'class_main_id' => 3,
                'major_id' => 6,
                'rombel_id' => 4,
                'created_at' => now()
            ],
        ];

        ClassRoom::insert($classRooms);
    }
}
