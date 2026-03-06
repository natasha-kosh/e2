<?php

namespace App\Providers;

use App\Contracts\SmsProviderInterface;
use App\Services\AfricasTalkingSmsProvider;
use App\Services\NullSmsProvider;
use App\Services\VonageSmsProvider;
use Illuminate\Support\ServiceProvider;

class SmsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SmsProviderInterface::class, function () {
            $defaultProvider = config('services.default_sms_provider', 'none');

            return match ($defaultProvider) {
                'vonage' => new VonageSmsProvider(),
                'africastalking' => new AfricasTalkingSmsProvider(),
                'none' => new NullSmsProvider(),
                default => new NullSmsProvider(),
            };
        });
    }



}
