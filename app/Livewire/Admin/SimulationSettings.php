<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\SimulationSetting;

class SimulationSettings extends Component
{
    public $settings;
    public $isSimulationActive = false;
    public $updateInterval = 60;
    public $dataRange = '24h';

    public function mount()
    {
        $this->loadSettings();
    }

    public function loadSettings()
    {
        $this->settings = SimulationSetting::first();
        if ($this->settings) {
            $this->isSimulationActive = $this->settings->is_active;
            $this->updateInterval = $this->settings->update_interval;
            $this->dataRange = $this->settings->data_range;
        }
    }

    public function saveSettings()
    {
        $validatedData = $this->validate([
            'updateInterval' => 'required|integer|min:1',
            'dataRange' => 'required|in:1h,6h,12h,24h,7d,30d',
        ]);

        $settings = SimulationSetting::firstOrNew();
        $settings->update_interval = $validatedData['updateInterval'];
        $settings->data_range = $validatedData['dataRange'];
        $settings->is_active = $this->isSimulationActive;
        $settings->save();

        $this->loadSettings();
        session()->flash('message', 'Settings saved successfully.');
    }

    public function toggleSimulation()
    {
        $this->isSimulationActive = !$this->isSimulationActive;
        $this->saveSettings();
    }

    public function render()
    {
        return view('livewire.admin.simulation-settings');
    }
}
