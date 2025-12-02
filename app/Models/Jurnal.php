<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Balping\HashSlug\HasHashSlug;

class Jurnal extends Model
{
    use HasFactory, HasHashSlug;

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

    protected $fillable = [
        'student_id',
        'work',
        'photo',
        'status',
        'reject_reason'
    ];

    public function Student()
    {
        return $this->belongsTo(Student::class);
    }
}
