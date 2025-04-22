<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AqiReading extends Model
{
    use HasFactory;

    protected $fillable = [
        'sensor_id',
        'aqi',
        'recorded_at',
    ];

    public $timestamps = false;

    protected $dates = ['recorded_at'];

    public function sensor()
    {
        return $this->belongsTo(Sensor::class);
    }
}
