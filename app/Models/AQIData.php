<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AQIData extends Model
{
    protected $table = 'aqi_data';
    
    protected $fillable = [
        'sensor_id', 'aqi_level', 'pm25', 'pm10', 
        'o3', 'no2', 'so2', 'co'
    ];

    public function sensor(): BelongsTo
    {
        return $this->belongsTo(Sensor::class);
    }
}