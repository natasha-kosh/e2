<?php

namespace App\Services;

use App\Contracts\SmsProviderInterface;
use App\Models\NotificationTemplate;

class SmsNotificationService
{
    private SmsProviderInterface $smsProvider;

    public function __construct(SmsProviderInterface $smsProvider)
    {
        $this->smsProvider = $smsProvider;
    }

    public function sendNotification(string $type, array $data, string $phoneNumber): ?bool
    {
        $template = $this->getTemplate($type);
        $message = $this->compileTemplate($template, $data);

        return $this->smsProvider->send($phoneNumber, $message);
    }

    protected function getTemplate(string $type): ?NotificationTemplate
    {
        // Fetch template from database
        return NotificationTemplate::where('type', $type)->firstOrFail();
    }

    protected function compileTemplate(NotificationTemplate $template, array $data)
    {
        $message = $template->content;

        foreach ($data as $key => $value) {
            $message = str_replace('{' . $key . '}', $value, $message);
        }

        return $message;
    }

}
