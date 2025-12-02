<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;

use App\Models\ClassRoom;
use App\Models\ClassMain;
use App\Models\Major;
use App\Models\Rombel;
use App\Models\FieldWorkOfPractice;

use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $classMainId = ClassMain::whereName($row['kelas'])->first()->id;
        $majorId = Major::whereName($row['jurusan'])->first()->id;
        $rombelId = Rombel::whereNumber($row['rombel'])->first()->id;

        $classRoomId = ClassRoom::whereClassMainId($classMainId)->whereMajorId($majorId)->whereRombelId($rombelId)->first()->id;

        return new Student([
            'nisn' => $row['nisn'],
            'nis' => $row['nis'],
            'name' => $row['nama'],
            'class_room_id' => $classRoomId,
            'gender' => $row['jenis_kelamin'],
            'password' => Hash::make('smkn4kng')
        ]);
    }
}
