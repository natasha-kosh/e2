<?php

namespace App\Enums;

enum NotificationType: string
{
    case RENT_DUE = 'rent_due';
    case PAYMENT_RECEIVED = 'payment_received';
    case PAYMENT_OVERDUE = 'payment_overdue';
    case MAINTENANCE_SCHEDULED = 'maintenance_scheduled';
    case INVOICE_GENERATED = 'invoice_generated';
    case WATER_READING = 'water_reading';
    case NEW_LEASE = 'new_lease';
    case OUTSTANDING_BALANCE = 'outstanding_balance';
    case DEPOSIT_REFUND = 'deposit_refund';
    case LANDLORD_REMITTANCE = 'landlord_remittance';
    case PAYMENT_CANCELLATION = 'payment_cancellation';

}
