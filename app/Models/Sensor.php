<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sensor extends Model
{
    protected $fillable = ['name', 'latitude', 'longitude', 'active'];

    public function aqiData(): HasMany
    {
        return $this->hasMany(AQIData::class);
    }

    public function latestAqiData(): HasOne
    {
        return $this->hasOne(AQIData::class)->latestOfMany();
    }
}