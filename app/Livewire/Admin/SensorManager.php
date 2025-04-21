<?php

// SensorManager.php
namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Sensor;

class SensorManager extends Component
{
    public $sensors = [];
    public $name, $location, $status = 'active';
    public $editingId = null;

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
        $validatedData = $this->validate([
            'name' => 'required|min:3',
            'location' => 'required',
            'status' => 'required|in:active,inactive',
        ]);

        if ($this->editingId) {
            $sensor = Sensor::find($this->editingId);
            $sensor->update($validatedData);
            $this->editingId = null;
        } else {
            Sensor::create($validatedData);
        }

        $this->resetInput();
        $this->loadSensors();
    }

    public function editSensor($id)
    {
        $sensor = Sensor::find($id);
        if ($sensor) {
            $this->editingId = $id;
            $this->name = $sensor->name;
            $this->location = $sensor->location;
            $this->status = $sensor->status;
        }
    }

    public function deleteSensor($id)
    {
        Sensor::find($id)->delete();
        $this->loadSensors();
    }

    public function resetInput()
    {
        $this->name = '';
        $this->location = '';
        $this->status = 'active';
        $this->editingId = null;
    }

    public function render()
    {
        return view('livewire.admin.sensor-manager');
    }
}
