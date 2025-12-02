<?php

namespace App\Imports;

use App\Models\FieldWorkOfPractice;
use App\Models\Mentor;
use Maatwebsite\Excel\Concerns\ToModel;

class FieldWorkOfPracticesImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new FieldWorkOfPractice([
            'place'     => $row[0],
            'address'    => $row[1],
            'mentor_id' => Mentor::whereName($row[2])->first()->id ?? NULL
        ]);
    }
}
