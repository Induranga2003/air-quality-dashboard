<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Sensor; // Assuming your sensor model is named Sensor

class SensorManagement extends Component
{
    public $sensors; // To store all sensors
    public $sensorName, $sensorLocation, $sensorId; // Form fields for adding/editing sensors
    public $editMode = false; // Flag for edit mode
    public $editSensorId; // To hold the sensor ID being edited

    // Called when the component is initialized
    public function mount()
    {
        $this->sensors = Sensor::all(); // Load all sensors from the database
    }

    // Save a new sensor
    public function saveSensor()
    {
        $validated = $this->validate([
            'sensorName' => 'required|string',
            'sensorLocation' => 'required|string',
            'sensorId' => 'required|unique:sensors',
        ]);

        Sensor::create([
            'name' => $this->sensorName,
            'location' => $this->sensorLocation,
            'sensor_id' => $this->sensorId,
            'status' => 'active', // Default sensor status
        ]);

        // Reset form fields and reload sensor list
        $this->resetInputFields();
        $this->sensors = Sensor::all(); // Reload sensors
    }

    // Edit an existing sensor
    public function editSensor($id)
    {
        $this->editMode = true; // Enable edit mode
        $sensor = Sensor::find($id); // Get sensor by ID
        $this->editSensorId = $id; // Store sensor ID
        $this->sensorName = $sensor->name;
        $this->sensorLocation = $sensor->location;
        $this->sensorId = $sensor->sensor_id;
    }

    // Update an existing sensor
    public function updateSensor()
    {
        $validated = $this->validate([
            'sensorName' => 'required|string',
            'sensorLocation' => 'required|string',
            'sensorId' => 'required|unique:sensors,sensor_id,' . $this->editSensorId,
        ]);

        Sensor::where('id', $this->editSensorId)->update([
            'name' => $this->sensorName,
            'location' => $this->sensorLocation,
            'sensor_id' => $this->sensorId,
        ]);

        // Reset fields and reload sensor list
        $this->resetInputFields();
        $this->editMode = false; // Disable edit mode
        $this->sensors = Sensor::all(); // Reload sensors
    }

    // Deactivate a sensor
    public function deactivateSensor($id)
    {
        Sensor::where('id', $id)->update(['status' => 'inactive']);
        $this->sensors = Sensor::all(); // Reload sensors
    }

    // Reset input fields after form submission
    public function resetInputFields()
    {
        $this->sensorName = '';
        $this->sensorLocation = '';
        $this->sensorId = '';
    }

    public function render()
    {
        return view('livewire.sensor-management');
    }
}

