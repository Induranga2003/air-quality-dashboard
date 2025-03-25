<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AQIData extends Model
{
    use HasFactory;

    protected $table = 'aqi_data';  // Ensure correct table name
    protected $fillable = ['sensor_id', 'aqi_level'];
}


