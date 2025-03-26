<?php

namespace App\Livewire;

use Livewire\Component;

class DataSimulation extends Component
{
    public $frequency, $baselineAqi, $simulationStatus = false;

    // Validation rules for the simulation parameters
    protected $rules = [
        'frequency' => 'required|numeric|min:1|max:60',  // Frequency in minutes (example validation)
        'baselineAqi' => 'required|numeric|min:0|max:500',  // Baseline AQI level range
    ];

    // Method to start the simulation
    public function startSimulation()
    {
        $this->validate();

        $this->simulationStatus = true;

        // Add your data simulation logic here (e.g., trigger a background job or handle real-time updates)
        // For example, you could dispatch a job or trigger an event that simulates AQI data.

        session()->flash('message', 'Data simulation started!');
    }

    // Method to stop the simulation
    public function stopSimulation()
    {
        $this->simulationStatus = false;

        // Stop the simulation logic here (e.g., stop background job, or disable simulation)
        
        session()->flash('message', 'Data simulation stopped!');
    }

    // Render the component view
    public function render()
    {
        return view('livewire.data-simulation');
    }
}
