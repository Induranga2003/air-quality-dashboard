<div>
    <form wire:submit.prevent="{{ $editMode ? 'updateSensor' : 'saveSensor' }}">
        <input type="text" wire:model="sensorName" placeholder="Sensor Name" />
        <input type="text" wire:model="sensorLocation" placeholder="Sensor Location" />
        <input type="text" wire:model="sensorId" placeholder="Sensor ID" />
        <button type="submit">{{ $editMode ? 'Update' : 'Save' }}</button>
    </form>

    <ul>
        @foreach($sensors as $sensor)
            <li>
                {{ $sensor->name }} - {{ $sensor->location }}
                <button wire:click="editSensor({{ $sensor->id }})">Edit</button>
                <button wire:click="deactivateSensor({{ $sensor->id }})">Deactivate</button>
            </li>
        @endforeach
    </ul>
</div>
