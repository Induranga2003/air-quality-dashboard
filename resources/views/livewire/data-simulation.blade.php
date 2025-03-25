<div>
    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <div>
        <h3>Data Simulation Configuration</h3>
        <form wire:submit.prevent="startSimulation">
            <div>
                <label for="frequency">Frequency (minutes):</label>
                <input type="number" id="frequency" wire:model="frequency" required>
                @error('frequency') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="baselineAqi">Baseline AQI:</label>
                <input type="number" id="baselineAqi" wire:model="baselineAqi" required>
                @error('baselineAqi') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div>
                @if($simulationStatus)
                    <button type="button" wire:click="stopSimulation">Stop Simulation</button>
                @else
                    <button type="submit">Start Simulation</button>
                @endif
            </div>
        </form>
    </div>
</div>
