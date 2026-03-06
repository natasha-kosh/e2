<?php

namespace App\Services;

use AfricasTalking\SDK\AfricasTalking;
use App\Contracts\SmsProviderInterface;
use Illuminate\Support\Facades\Log;

class AfricasTalkingSmsProvider implements SmsProviderInterface
{
    private AfricasTalking $client;

    public function __construct()
    {
        $this->client = new AfricasTalking(
            username: config('services.africastalking.username'),
            apiKey: config('services.africastalking.api_key')
        );
    }

    public function send(string $to, string $message): bool
    {
        try {
            $response = $this->client->sms()->send([
                'to' => $to,
                'message' => $message,
                'from' => config('services.africastalking.from'),
                'enqueue'=>1
            ]);

            Log::debug('AfricasTalking SMS Response: ' . json_encode($response));

            return !empty($response['data']->SMSMessageData->Recipients);
        } catch (\Exception $e) {
            \Log::error('AfricasTalking SMS Error: ' . $e->getMessage());
            return false;
        }
    }
}
