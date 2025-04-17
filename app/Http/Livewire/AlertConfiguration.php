<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Cache;

class AlertConfiguration extends Component
{
    public $thresholds = [
        'moderate' => 51,
        'unhealthy_sensitive' => 101,
        'unhealthy' => 151,
        'very_unhealthy' => 201,
        'hazardous' => 301
    ];
    
    public $alertEnabled = true;
    public $notifyPublic = true;
    public $emailEnabled = false;
    public $emailAddress = '';
    
    protected $rules = [
        'thresholds.moderate' => 'required|integer|min:1|max:100',
        'thresholds.unhealthy_sensitive' => 'required|integer|min:51|max:150',
        'thresholds.unhealthy' => 'required|integer|min:101|max:200',
        'thresholds.very_unhealthy' => 'required|integer|min:151|max:300',
        'thresholds.hazardous' => 'required|integer|min:201|max:500',
        'alertEnabled' => 'boolean',
        'notifyPublic' => 'boolean',
        'emailEnabled' => 'boolean',
        'emailAddress' => 'nullable|email'
    ];
    
    public function mount()
    {
        // Load settings from cache
        $cachedThresholds = Cache::get('alert_thresholds');
        if ($cachedThresholds) {
            $this->thresholds = $cachedThresholds;
        }
        
        $this->alertEnabled = Cache::get('alert_enabled', true);
        $this->notifyPublic = Cache::get('notify_public', true);
        $this->emailEnabled = Cache::get('email_alerts_enabled', false);
        $this->emailAddress = Cache::get('alert_email_address', '');
    }
    
    public function saveThresholds()
    {
        $this->validate([
            'thresholds.moderate' => 'required|integer|min:1|max:100',
            'thresholds.unhealthy_sensitive' => 'required|integer|min:51|max:150',
            'thresholds.unhealthy' => 'required|integer|min:101|max:200',
            'thresholds.very_unhealthy' => 'required|integer|min:151|max:300',
            'thresholds.hazardous' => 'required|integer|min:201|max:500',
        ]);
        
        // Save thresholds to cache
        Cache::put('alert_thresholds', $this->thresholds);
        
        session()->flash('threshold_message', 'Alert thresholds saved successfully.');
    }
    
    public function saveAlertSettings()
    {
        $this->validate([
            'alertEnabled' => 'boolean',
            'notifyPublic' => 'boolean',
            'emailEnabled' => 'boolean',
            'emailAddress' => $this->emailEnabled ? 'required|email' : 'nullable|email',
        ]);
        
        // Save settings to cache
        Cache::put('alert_enabled', $this->alertEnabled);
        Cache::put('notify_public', $this->notifyPublic);
        Cache::put('email_alerts_enabled', $this->emailEnabled);
        Cache::put('alert_email_address', $this->emailAddress);
        
        session()->flash('settings_message', 'Alert settings saved successfully.');
    }
    
    public function render()
    {
        return view('livewire.alert-configuration')
            ->layout('layouts.admin', ['header' => 'Alert Configuration']);
    }
} 