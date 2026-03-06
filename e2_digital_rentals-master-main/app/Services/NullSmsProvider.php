<?php

namespace App\Services;

use App\Contracts\SmsProviderInterface;
use Illuminate\Support\Facades\Log;

class NullSmsProvider implements SmsProviderInterface
{
    public function send(string $to, string $message): bool
    {
        Log::info('SMS is disabled. Would have sent:', [
            'to' => $to,
            'message' => $message
        ]);
        return true;
    }

}
