<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Student;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class StudentTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $studentRole = Role::create(['guard_name' => 'student', 'name' => 'Student']);
        $studentPermissions = ['create', 'read', 'update', 'delete'];

        foreach ($studentPermissions as $sp) {
            $permission = Permission::create(['guard_name' => 'student', 'name' => $sp]);
            $studentRole->givePermissionTo($sp);
        }

        $studentUser1 = Student::create([
            'nisn' => '1234567891',
            'nis' => '1234567891',
            'name' => 'Fikri Khairul Shaleh',
            'class_room_id' => 1,
            'gender' => 'M',
            'password' => Hash::make('asdasd')
        ]);

        $studentUser1->assignRole($studentRole);

        $studentUser2 = Student::create([
            'nisn' => '1234567892',
            'nis' => '1234567892',
            'name' => 'Fikri Khairul Shaleh',
            'class_room_id' => 1,
            'gender' => 'M',
            'password' => Hash::make('asdasd')
        ]);

        $studentUser2->assignRole($studentRole);

        $studentUser2 = Student::create([
            'nisn' => '1234567893',
            'nis' => '1234567893',
            'name' => 'Fikri Khairul Shaleh',
            'class_room_id' => 1,
            'gender' => 'M',
            'password' => Hash::make('asdasd')
        ]);

        $studentUser2->assignRole($studentRole);
    }
}
