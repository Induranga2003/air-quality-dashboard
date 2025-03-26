<div>
    <form wire:submit.prevent="saveAlertSettings">
        <label for="moderate">Moderate Threshold</label>
        <input type="number" wire:model="moderateThreshold" />

        <label for="unhealthy">Unhealthy Threshold</label>
        <input type="number" wire:model="unhealthyThreshold" />
        
        <button type="submit">Save Alerts</button>
    </form>
</div>
