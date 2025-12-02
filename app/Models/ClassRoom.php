<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Balping\HashSlug\HasHashSlug;
use Rennokki\QueryCache\Traits\QueryCacheable;

class ClassRoom extends Model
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
        'class_main_id',
        'major_id',
        'rombel_id'
    ];

    public function ClassMain()
    {
        return $this->belongsTo(ClassMain::class);
    }

    public function Major()
    {
        return $this->belongsTo(Major::class);
    }

    public function Rombel()
    {
        return $this->belongsTo(Rombel::class);
    }
}
