<?php

namespace App\Channels;

use App\Contracts\SmsProviderInterface;
use Illuminate\Notifications\Notification;

class SmsChannel
{
    private $smsProvider;

    public function __construct(SmsProviderInterface $smsProvider)
    {
        $this->smsProvider = $smsProvider;
    }

    public function send($notifiable, Notification $notification)
    {
        if (!method_exists($notifiable, 'routeNotificationForSms')) {
            throw new \Exception('Notifiable must implement routeNotificationForSms()');
        }

        $message = $notification->toSms($notifiable);
        $to = $notifiable->routeNotificationForSms();

        return $this->smsProvider->send($to, $message);
    }

}
