<!-- resources/views/livewire/admin/sensor-manager.blade.php -->
<div>
    <h2>Sensor Manager</h2>

    <form wire:submit.prevent="saveSensor">
        <input type="text" wire:model="sensor_id" placeholder="Sensor ID">
        <input type="text" wire:model="location" placeholder="Location">
        <input type="text" wire:model="latitude" placeholder="Latitude">
        <input type="text" wire:model="longitude" placeholder="Longitude">
        <label>
            <input type="checkbox" wire:model="active"> Active
        </label>
        <button type="submit">{{ $editId ? 'Update' : 'Create' }} Sensor</button>
    </form>

    <hr>

    <table>
        <tr><th>ID</th><th>Location</th><th>Lat</th><th>Long</th><th>Actions</th></tr>
        @foreach ($sensors as $sensor)
            <tr>
                <td>{{ $sensor->sensor_id }}</td>
                <td>{{ $sensor->location }}</td>
                <td>{{ $sensor->latitude }}</td>
                <td>{{ $sensor->longitude }}</td>
                <td>
                    <button wire:click="editSensor({{ $sensor->id }})">Edit</button>
                    <button wire:click="deleteSensor({{ $sensor->id }})">Delete</button>
                </td>
            </tr>
        @endforeach
    </table>
</div>
