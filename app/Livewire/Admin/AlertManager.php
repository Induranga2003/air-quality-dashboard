<?php

namespace App\Livewire;

use Livewire\Component;

class AlertConfiguration extends Component
{

    public $moderateThreshold, $unhealthyThreshold;

    public function saveAlertSettings()
    {
        // Save alert thresholds to the database or configuration file
    }
    
    public function render()
    {
        return view('livewire.alert-configuration');
    }
}
