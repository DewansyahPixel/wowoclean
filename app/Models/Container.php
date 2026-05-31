<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Container extends Model
{
    protected $fillable = [
        'container_code',
        'location',
        'waste_type',
        'status'
    ];

    public function trackingLogs()
    {
        return $this->hasMany(TrackingLog::class);
    }
}