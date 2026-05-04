<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = [
        'mountain_id',
        'name',
        'difficulty',
        'distance_km',
        'estimated_duration_hours',
        'description',
        'status',
    ];

    public function mountain()
    {
        return $this->belongsTo(Mountain::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
