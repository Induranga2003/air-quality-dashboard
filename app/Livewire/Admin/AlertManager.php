<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class AlertManager extends Component
{
    public $moderateThreshold, $unhealthyThreshold;

    public function saveAlertSettings()
    {
        // Save alert thresholds to the database or configuration file
    }
    
    public function render()
    {
        return view('livewire.admin.alert-manager');
    }
}
