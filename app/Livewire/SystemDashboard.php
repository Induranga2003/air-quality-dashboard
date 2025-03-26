<?php

namespace App\Livewire;

use Livewire\Component;

class SystemDashboard extends Component
{   
    public $systemStatus = 'Running';
    public $activeSensors = 10; // Get this dynamically from the database

    public function render()
    {
        return view('livewire.system-dashboard');
    }
}
