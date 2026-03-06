<?php

namespace App\Services;

use App\Providers\SmsServiceProvider;

class SMSManager
{
    private SmsServiceProvider $provider;

    public function __construct(SmsServiceProvider $provider)
    {
        $this->provider = $provider;
    }

    public function send(string $to, string $message): bool
    {
        return $this->provider->send($to, $message);
    }

}
