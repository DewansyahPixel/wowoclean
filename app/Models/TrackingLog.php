<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrackingLog extends Model
{
    protected $fillable = [
        'container_id',
        'current_location',
        'recorded_at'
    ];

    public function container()
    {
        return $this->belongsTo(Container::class);
    }
}