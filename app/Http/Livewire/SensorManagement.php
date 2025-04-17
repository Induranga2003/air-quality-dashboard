<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Sensor;
use Livewire\WithPagination;

class SensorManagement extends Component
{
    use WithPagination;

    public $name;
    public $latitude;
    public $longitude;
    public $active = true;
    public $editMode = false;
    public $sensorId;
    public $searchQuery = '';
    public $showMap = false;
    public $tempLatitude;
    public $tempLongitude;

    protected $listeners = ['mapLocationSelected', 'refreshSensors' => '$refresh'];

    // Validation rules
    protected $rules = [
        'name' => 'required|string|max:255',
        'latitude' => 'required|numeric|between:-90,90',
        'longitude' => 'required|numeric|between:-180,180',
        'active' => 'boolean',
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function toggleMap()
    {
        $this->showMap = !$this->showMap;
        if ($this->showMap) {
            // Default map to Colombo coordinates
            $this->tempLatitude = $this->latitude ?? 6.9271;
            $this->tempLongitude = $this->longitude ?? 79.8612;
        }
    }

    public function mapLocationSelected($lat, $lng)
    {
        $this->latitude = $lat;
        $this->longitude = $lng;
        $this->showMap = false;
    }

    public function create()
    {
        $this->resetValidation();
        $this->resetInputFields();
        $this->editMode = false;
    }

    public function store()
    {
        // Validate form
        $this->validate();

        // Create new sensor
        Sensor::create([
            'name' => $this->name,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'active' => $this->active,
        ]);

        // Reset form
        $this->resetInputFields();
        
        // Show success message
        session()->flash('message', 'Sensor created successfully.');
    }

    public function edit($id)
    {
        $this->resetValidation();
        $sensor = Sensor::findOrFail($id);
        $this->sensorId = $id;
        $this->name = $sensor->name;
        $this->latitude = $sensor->latitude;
        $this->longitude = $sensor->longitude;
        $this->active = $sensor->active;
        $this->editMode = true;
    }

    public function update()
    {
        // Validate form
        $this->validate();

        // Update sensor
        $sensor = Sensor::findOrFail($this->sensorId);
        $sensor->update([
            'name' => $this->name,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'active' => $this->active,
        ]);

        // Reset form
        $this->resetInputFields();
        
        // Show success message
        session()->flash('message', 'Sensor updated successfully.');
    }

    public function toggleActive($id)
    {
        $sensor = Sensor::findOrFail($id);
        $sensor->active = !$sensor->active;
        $sensor->save();
        
        session()->flash('message', $sensor->active ? 'Sensor activated' : 'Sensor deactivated');
    }

    public function resetInputFields()
    {
        $this->name = '';
        $this->latitude = '';
        $this->longitude = '';
        $this->active = true;
        $this->editMode = false;
        $this->sensorId = null;
    }

    public function render()
    {
        $query = Sensor::query();
        
        if (!empty($this->searchQuery)) {
            $query->where('name', 'like', '%' . $this->searchQuery . '%');
        }
        
        $sensors = $query->latest()->paginate(10);
        
        return view('livewire.sensor-management', [
            'sensors' => $sensors,
        ])->layout('layouts.admin', ['header' => 'Sensor Management']);
    }
}

