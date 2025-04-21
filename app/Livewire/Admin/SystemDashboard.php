<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class SystemDashboard extends Component
{   
    public $systemStatus = 'Running';
    public $activeSensors = 10; // Get this dynamically from the database

    public function render()
    {
        return view('livewire.admin.system-dashboard');
    }
}
