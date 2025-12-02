<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            MajorTableSeeder::class,
            ClassMainTableSeeder::class,
            RombelTableSeeder::class,
            ClassRoomTableSeeder::class,
            UserTableSeeder::class,
            StudentTableSeeder::class
        ]);
    }
}
