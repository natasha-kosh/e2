<?php

namespace App\Livewire\Settings;

use Illuminate\Support\Facades\Artisan;
use Livewire\Component;

class SmsGatewaysSettingComponent extends Component
{
    public $africastalking_username;
    public $africastalking_api_key;
    public $africastalking_from;
    public $vonage_api_key;
    public $vonage_api_secret;
    public $vonage_from;

    public $default_gateway = 'none';

    public function rules(): array
    {
        return [
            'default_gateway' => 'required|in:none,africastalking,vonage',
            'africastalking_username' => 'required_if:default_gateway,africastalking',
            'africastalking_api_key' => 'required_if:default_gateway,africastalking',
//            'africastalking_from' => 'required_if:default_gateway,africastalking',
            'vonage_api_key' => 'required_if:default_gateway,vonage',
            'vonage_api_secret' => 'required_if:default_gateway,vonage',
//            'vonage_from' => 'required_if:default_gateway,vonage',
        ];
    }

    public function mount(): void
    {
        $this->default_gateway = setting('default_sms_gateway');
        $this->africastalking_username = setting('africastalking_username');
        $this->africastalking_api_key = setting('africastalking_api_key');
        $this->africastalking_from = setting('africastalking_from');
        $this->vonage_api_key = setting('vonage_api_key');
        $this->vonage_api_secret = setting('vonage_api_secret');
        $this->vonage_from = setting('vonage_from');
    }

    public function render(): \Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\View\View
    {
        return view('livewire.settings.sms-gateways-setting-component');
    }

    public function saveSettings(): void
    {
        $this->validate();

        setting(['default_sms_gateway' => $this->default_gateway]);
        setting(['africastalking_username' => $this->africastalking_username]);
        setting(['africastalking_api_key' => $this->africastalking_api_key]);
        setting(['africastalking_from' => $this->africastalking_from]);
        setting(['vonage_api_key' => $this->vonage_api_key]);
        setting(['vonage_api_secret' => $this->vonage_api_secret]);
        setting(['vonage_from' => $this->vonage_from]);
        setting()->save();

        //Run command to optimize:clear
        Artisan::call('optimize:clear');

        session()->flash('message', __('Settings saved successfully.'));

    }
}
