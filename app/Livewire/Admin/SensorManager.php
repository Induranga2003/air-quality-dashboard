<?php

// SensorManager.php
namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Sensor;

class SensorManager extends Component
{
    public $sensor_id, $location, $latitude, $longitude, $active = true;
    public $sensors, $editId = null;

    public function mount()
    {
        $this->loadSensors();
    }

    public function loadSensors()
    {
        $this->sensors = Sensor::all();
    }

    public function saveSensor()
    {
        $data = $this->validate([
            'sensor_id' => 'required|string',
            'location' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        Sensor::updateOrCreate(
            ['id' => $this->editId],
            array_merge($data, ['active' => $this->active])
        );

        $this->resetInput();
        $this->loadSensors();
    }

    public function editSensor($id)
    {
        $sensor = Sensor::find($id);
        $this->editId = $sensor->id;
        $this->sensor_id = $sensor->sensor_id;
        $this->location = $sensor->location;
        $this->latitude = $sensor->latitude;
        $this->longitude = $sensor->longitude;
        $this->active = $sensor->active;
    }

    public function deleteSensor($id)
    {
        Sensor::find($id)->delete();
        $this->loadSensors();
    }

    public function resetInput()
    {
        $this->sensor_id = '';
        $this->location = '';
        $this->latitude = '';
        $this->longitude = '';
        $this->active = true;
        $this->editId = null;
    }

    public function render()
    {
        return view('livewire.admin.sensor-manager');
    }
}
