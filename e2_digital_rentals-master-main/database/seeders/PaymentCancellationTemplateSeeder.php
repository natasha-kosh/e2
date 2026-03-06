<?php

namespace Database\Seeders;

use App\Enums\NotificationType;
use App\Models\NotificationTemplate;
use Illuminate\Database\Seeder;

class PaymentCancellationTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'type' => NotificationType::PAYMENT_CANCELLATION,
                'content' => 'Dear {tenant_name}! We have canceled your payment of {amount}.Receipt No: {receipt_number}.Balance: {balance}.',
                'placeholders' => ['tenant_name', 'amount', 'receipt_number','balance'],
                'description' => 'Confirmation message when payment is canceled'
            ],
        ];

        foreach ($templates as $template) {
            NotificationTemplate::updateOrCreate(
                ['type' => $template['type']], // The unique identifier to check against
                $template // The data to update or create with
            );
        }
    }
}
