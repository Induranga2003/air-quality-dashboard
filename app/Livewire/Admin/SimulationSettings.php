<?php



namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\SimulationSetting;

class SimulationSettings extends Component
{
    public $frequency;
    public $baseline_aqi;
    public $variation;
    public $is_running;

    public function mount()
    {
        $settings = SimulationSetting::first();
        if ($settings) {
            $this->frequency = $settings->frequency;
            $this->baseline_aqi = $settings->baseline_aqi;
            $this->variation = $settings->variation;
            $this->is_running = $settings->is_running;
        } else {
            // Set default values
            $this->frequency = 5;
            $this->baseline_aqi = 50;
            $this->variation = 10;
            $this->is_running = false;
        }
    }

    public function saveSettings()
    {
        $this->validate([
            'frequency' => 'required|integer|min:1',
            'baseline_aqi' => 'required|integer|min:0',
            'variation' => 'required|integer|min:0',
        ]);

        SimulationSetting::updateOrCreate(
            ['id' => 1],
            [
                'frequency' => $this->frequency,
                'baseline_aqi' => $this->baseline_aqi,
                'variation' => $this->variation,
                'is_running' => $this->is_running,
            ]
        );

        session()->flash('message', 'Simulation settings updated successfully.');
    }

    public function toggleSimulation()
    {
        $this->is_running = !$this->is_running;
        $this->saveSettings();
    }

    public function render()
    {
        return view('livewire.admin.simulation-settings');
    }
}
