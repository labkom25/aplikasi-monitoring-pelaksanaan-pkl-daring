<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Balping\HashSlug\HasHashSlug;

class FieldWorkOfPractice extends Model
{
    use HasFactory, HasHashSlug;

    protected $fillable = [
        'place',
        'address',
        'mentor_id'
    ];

    public function Mentor()
    {
        return $this->belongsTo(Mentor::class);
    }
}
