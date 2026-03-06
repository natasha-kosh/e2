<?php

namespace Database\Seeders;

use App\Enums\NotificationType;
use App\Models\NotificationTemplate;
use Illuminate\Database\Seeder;

class NotificationTemplatesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'type' => NotificationType::RENT_DUE,
                'content' => 'Dear {tenant_name}, your rent payment of {amount} is due on {due_date}. Please ensure timely payment to avoid any late fees.',
                'placeholders' => ['tenant_name', 'amount', 'due_date'],
                'description' => 'Sent to remind tenants about upcoming rent payments'
            ],
            [
                'type' => NotificationType::PAYMENT_RECEIVED,
                'content' => 'Thank you {tenant_name}! We have received your payment of {amount}.Receipt No: {receipt_number}.Balance: {balance}.',
                'placeholders' => ['tenant_name', 'amount', 'receipt_number','balance'],
                'description' => 'Confirmation message when payment is received'
            ],
            [
                'type' => NotificationType::PAYMENT_OVERDUE,
                'content' => 'URGENT: {tenant_name}, your payment of {amount} was due on {due_date} and is now overdue. Please make the payment immediately to avoid additional charges.',
                'placeholders' => ['tenant_name', 'amount', 'due_date'],
                'description' => 'Sent when payment is overdue'
            ],
            [
                'type' => NotificationType::MAINTENANCE_SCHEDULED,
                'content' => 'Dear {tenant_name}, maintenance work has been scheduled for your unit on {schedule_date} at {schedule_time}. Type of work: {work_type}. Please ensure access to the property.',
                'placeholders' => ['tenant_name', 'schedule_date', 'schedule_time', 'work_type'],
                'description' => 'Notification for scheduled maintenance'
            ],
            [
                'type' => NotificationType::INVOICE_GENERATED,
                'content' => 'New invoice generated for {tenant_name}. Invoice #{invoice_number} for {amount} has been generated for {service_period}. Due date: {due_date}.',
                'placeholders' => ['tenant_name', 'invoice_number', 'amount', 'service_period', 'due_date'],
                'description' => 'Sent when a new invoice is generated'
            ],
            [
                'type' => NotificationType::WATER_READING,
                'content' => 'Dear {tenant_name}, your current water bill amount is {amount}.Units consumed: {units_consumed}. Previous reading: {previous_reading}. Current reading: {current_reading}.',
                'placeholders' => ['tenant_name', 'amount', 'units_consumed', 'previous_reading', 'current_reading'],
                'description' => 'Sent when water bill is read and sent to tenants'
            ],
            [
                'type' => NotificationType::NEW_LEASE,
                'content' => 'Welcome {tenant_name}, your lease has been created.Active as of {start_date}',
                'placeholders' => ['tenant_name', 'start_date', 'end_date'],
                'description' => 'Sent to tenant a new lease is created'
            ],
            [
                'type'=>NotificationType::OUTSTANDING_BALANCE,
                'content'=>'Dear {tenant_name}, your outstanding balance is {amount}.',
                'placeholders'=>['tenant_name','amount'],
                'description'=>'Sent when outstanding balance is due'
            ],
            [
                'type'=>NotificationType::DEPOSIT_REFUND,
                'content'=>'Dear {tenant_name}, your deposit of {amount} has been refunded.',
                'placeholders'=>['tenant_name','amount'],
                'description'=>'Sent when deposit is refunded'
            ],
            [
                'type'=>NotificationType::LANDLORD_REMITTANCE,
                'content'=>'Dear {landlord_name}, we have remitted {amount} to your account,collections from {period_from} to {period_to}.Receipt No: {receipt_number}.',
                'placeholders'=>['landlord_name','amount','period_from','period_to','receipt_number'],
                'description'=>'Sent when landlord remittance is made'
            ]
        ];

        foreach ($templates as $template) {
            NotificationTemplate::updateOrCreate(
                ['type' => $template['type']], // The unique identifier to check against
                $template // The data to update or create with
            );
        }
    }
}
