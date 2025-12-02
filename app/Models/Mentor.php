<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'phone'];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function Students()
    {
        return $this->belongsToMany(Student::class, 'mentor_student', 'mentor_id', 'student_id');
    }
}
