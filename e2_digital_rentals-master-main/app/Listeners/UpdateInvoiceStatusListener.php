<?php

namespace App\Listeners;

use App\Enums\PaymentStatusEnum;
use App\Events\InvoicePaidEvent;
use App\Services\InvoicePaymentService;

class UpdateInvoiceStatusListener
{

    protected InvoicePaymentService $invoicePaymentService;

    public function __construct(InvoicePaymentService $invoicePaymentService)
    {
        $this->invoicePaymentService = $invoicePaymentService;
    }

    public function handle(InvoicePaidEvent $event): void
    {
        $invoice = $event->invoice;
        $invoice->fresh();
        $paidAmount = $invoice->verified_payments()->sum('amount');
        $totalPayable = $invoice->amount + $invoice->bills_amount;
        $unpaidAmount = $totalPayable - $paidAmount;
        $transactionReference = $invoice->payments()->latest('created_at')->first()?->reference_number;
        $paymentMethod = $invoice->payments()->latest('created_at')->first()?->payment_method;


        switch (true) {
            case $unpaidAmount == 0:
                $invoice->update([
                    'status' => PaymentStatusEnum::PAID,
                ]);
                break;
            case $unpaidAmount > 0:
                $invoice->update([
                    'status' => PaymentStatusEnum::PARTIALLY_PAID,
                ]);
                break;
            case $unpaidAmount < 0:
                // $invoice->update([
                //     'status' => PaymentStatusEnum::OVER_PAID,
                // ]);
                // $overpaidAmount = abs($unpaidAmount);
                // $tenant = $invoice->tenant;
                // $overpayment = $tenant->overpayment;

                // if ($overpayment) {
                //     $overpayment->update(['amount' => $overpayment->amount + $overpaidAmount]);
                // } else {
                //     $tenant->overpayment()->create(['amount' => $overpaidAmount]);
                // }

                // $invoice->update(['status' => PaymentStatusEnum::OVER_PAID]);
                // $overpaidAmount = abs($unpaidAmount);


                //New logic to distribute overpayment to pending water bill invoices
                $overpaidAmount = abs($unpaidAmount);

                logger()->info("Invoice {$invoice} overpayment BEFORE distribution: {$overpaidAmount}");

                $latestPayment = $invoice->payments()
                    ->latest('created_at')
                    ->first();

                //  Apply overpayment to water invoices and pending rent invoices
                $this->invoicePaymentService->applyOverpayment(
                    $invoice->tenant,
                    $overpaidAmount,
                    $paymentMethod,
                    $transactionReference,
                    $invoice->id,  // Current invoice ID to exclude from redistribution
                    $invoice->house_id,  // House ID to find related invoices
                    $latestPayment->paid_at,  //Pass the original payment date
                );


                // After redistribution, check if any overpayment remains
                $invoice->tenant->refresh();
                $remainingOverpayment = $invoice->tenant->overpayment?->amount ?? 0;

                logger()->info("Invoice {$invoice->id} overpayment AFTER distribution: {$remainingOverpayment}");

                logger()->info("Invoice {$invoice->id} invoice amount: {$invoice->amount}");

                //Update invoice status and paid amount after overpayment distribution
                $prevInvoiceStatus = $invoice->status;
                $newStatus = PaymentStatusEnum::PAID;
                $newPaidAmount = $invoice->amount;

                if ($remainingOverpayment > 0) {
                    $newStatus = PaymentStatusEnum::OVER_PAID;
                    $newPaidAmount = $invoice->amount + $remainingOverpayment;
                }

                $invoice->update([
                    'paid_amount' => $newPaidAmount,
                    'status' => $newStatus,
                ]);

                //Update latest payment for this invoice
                $latestPayment = $invoice->payments()
                    ->latest('created_at')
                    ->first();  

                if ($latestPayment && $prevInvoiceStatus === PaymentStatusEnum::PENDING) {
                    $latestPayment->update([
                        'amount' => $newPaidAmount,
                    ]);

                    logger()->info("Payment {$latestPayment->id} updated with new amount: {$newPaidAmount}");
                } else {
                    logger()->warning("No payment found for Invoice {$invoice->id} to update.");
                }



                break;
        }
    }
}
