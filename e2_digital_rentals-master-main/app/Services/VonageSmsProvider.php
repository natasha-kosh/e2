<?php

namespace App\Services;

use App\Contracts\SmsProviderInterface;
use Psr\Http\Client\ClientExceptionInterface;
use Vonage\Client;
use Vonage\Client\Credentials\Basic;

class VonageSmsProvider implements SmsProviderInterface
{
    private $client;

    public function __construct()
    {
        $this->client = new Client(
            new Basic(
                config('services.vonage.api_key'),
                config('services.vonage.api_secret')
            )
        );
    }

    public function send(string $to, string $message): bool
    {
        try {

            $text = new \Vonage\SMS\Message\SMS(to: $to, from: config('services.vonage.from'), message: $message);
            $text->setClientRef('rms-message');


            $response = $this->client->sms()->send($text);

            return $response->current()->getStatus() == 0;
        } catch (\Exception $e) {
            \Log::error('Vonage SMS Error: ' . $e->getMessage());
            return false;
        } catch (ClientExceptionInterface $e) {
            \Log::error('Vonage SMS Error: ' . $e->getMessage());
            return false;
        }
    }

}
