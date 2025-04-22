<!-- resources/views/livewire/admin/simulation-settings.blade.php -->

<div>
    <h2>Data Simulation Settings</h2>

    @if (session()->has('message'))
        <div style="color: green;">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="saveSettings">
        <div>
            <label for="frequency">Frequency (minutes):</label>
            <input type="number" id="frequency" wire:model="frequency">
            @error('frequency') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="baseline_aqi">Baseline AQI:</label>
            <input type="number" id="baseline_aqi" wire:model="baseline_aqi">
            @error('baseline_aqi') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="variation">Variation:</label>
            <input type="number" id="variation" wire:model="variation">
            @error('variation') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="is_running">Simulation Status:</label>
            <input type="checkbox" id="is_running" wire:model="is_running">
            {{ $is_running ? 'Running' : 'Stopped' }}
        </div>

        <button type="submit">Save Settings</button>
    </form>

    <button wire:click="toggleSimulation">
        {{ $is_running ? 'Stop Simulation' : 'Start Simulation' }}
    </button>
</div>
