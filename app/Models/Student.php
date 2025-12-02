<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

use Spatie\Permission\Traits\HasRoles;
use Balping\HashSlug\HasHashSlug;
use Illuminate\Database\Eloquent\Builder;

class Student extends Authenticatable
{
    use HasRoles, HasHashSlug;

     /**
     * Specify the amount of time to cache queries.
     * Do not specify or set it to null to disable caching.
     *
     * @var int|\DateTime
     */
    public $cacheFor = 3600;

    /**
     * Invalidate the cache automatically
     * upon update in the database.
     *
     * @var bool
     */
    protected static $flushCacheOnUpdate = true;

    protected $guard = 'student';

    protected $fillable = [
        'nisn',
        'nis',
        'name',
        'class_room_id',
        'gender',
        'password',
        'field_work_of_practice_id'
    ];

    protected $hidden = [
     'password', 'remember_token',
    ];

    public function ClassRoom()
    {
        return $this->belongsTo(ClassRoom::class);
    }

    public function CheckIn()
    {
        return $this->hasOne(CheckIn::class);
    }

    public function CheckIns()
    {
        return $this->hasMany(CheckIn::class);
    }

    public function CheckOut()
    {
        return $this->hasOne(CheckOut::class);
    }

    public function Mentors()
    {
        return $this->belongsToMany(Mentor::class, 'mentor_student', 'student_id', 'mentor_id');
    }
}
