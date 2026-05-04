<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mountain extends Model
{
    protected $fillable = [
        'name',
        'location',
        'max_altitude',
        'description',
        'status',
    ];

    public function routes()
    {
        return $this->hasMany(Route::class);
    }
}
