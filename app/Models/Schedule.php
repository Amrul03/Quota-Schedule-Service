<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = [
        'route_id',
        'date',
        'max_quota',
        'booked_quota',
        'status',
    ];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    // Helper: sisa kuota
    public function getRemainingQuotaAttribute()
    {
        return $this->max_quota - $this->booked_quota;
    }
}
