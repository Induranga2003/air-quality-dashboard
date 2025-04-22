<?php

// app/Models/SimulationSetting.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SimulationSetting extends Model
{
    protected $fillable = [
        'frequency',
        'baseline_aqi',
        'variation',
        'is_running',
    ];
}

