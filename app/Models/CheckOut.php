<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Balping\HashSlug\HasHashSlug;
use Rennokki\QueryCache\Traits\QueryCacheable;

class CheckOut extends Model
{
    use HasFactory, HasHashSlug, QueryCacheable;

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
        'check_in_id',
        'photo',
        'latitude',
        'longitude'
    ];

    public function CheckIn()
    {
        return $this->belongsTo(CheckIn::class);
    }

    public function Student()
    {
        return $this->belongsTo(Student::class);
    }
}
