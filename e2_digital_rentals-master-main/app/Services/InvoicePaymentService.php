<?php

namespace App\Services;

use App\Enums\PaymentStatusEnum;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use App\Models\WaterPayment;

class InvoicePaymentService
{
    const AUTO_OVERPAYMENT_NOTE = 'AUTO-OVERPAYMENT';

    // Apply overpayment to water invoices, then rent invoices, then store remainder
    public function applyOverpayment(
        User $tenant,
        float $overpaidAmount,
        string $paymentMethod,
        ?string $referenceNumber,
        ?string $currentInvoiceId = null,
        ?string $houseId = null,
        ?\DateTime $paymentDate = null
    ): void {
        logger()->info("Starting overpayment distribution for tenant {$tenant->id}. Amount: {$overpaidAmount}");

        $overpaymentNote = $currentInvoiceId
            ? self::AUTO_OVERPAYMENT_NOTE . " - Invoice#{$currentInvoiceId}"
            : self::AUTO_OVERPAYMENT_NOTE;

        // Step 1: Apply to water invoices first
        $overpaidAmount = $this->applyToWaterInvoices(
            $tenant,
            $overpaidAmount,
            $paymentMethod,
            $referenceNumber,
            $overpaymentNote,
            $paymentDate
        );

        logger()->info("After water invoices, remaining overpayment: {$overpaidAmount}");

        // Step 2: Apply to other pending rent invoices for the same house and tenant
        if ($overpaidAmount > 0 && $houseId) {
            $overpaidAmount = $this->applyToRentInvoices(
                $tenant,
                $overpaidAmount,
                $paymentMethod,
                $referenceNumber,
                $currentInvoiceId,
                $houseId,
                $overpaymentNote,
                $paymentDate
            );

            logger()->info("After rent invoices, remaining overpayment: {$overpaidAmount}");
        }

        // Step 3: Store any remaining overpayment
        if ($overpaidAmount > 0) {
            $this->storeRemainingOverpayment($tenant, $overpaidAmount);
            logger()->info("Stored remaining overpayment: {$overpaidAmount}");
        }
    }

    // Apply overpayment to water invoices
    protected function applyToWaterInvoices(
        User $tenant,
        float $overpaidAmount,
        string $paymentMethod,
        ?string $referenceNumber,
        string $overpaymentNote,
        ?\DateTime $paymentDate = null
    ): float {
        $waterInvoices = $tenant->waterInvoices()
            ->where('status', '!=', PaymentStatusEnum::PAID)
            ->orderBy('created_at')
            ->get();

        logger()->info("Pending water invoices for tenant {$tenant->id}: {$waterInvoices->count()} found, total amount: {$waterInvoices->sum('amount')}");

        foreach ($waterInvoices as $waterInvoice) {
            if ($overpaidAmount <= 0)
                break;

            $waterUnpaid = $waterInvoice->amount - $waterInvoice->paid_amount;

            if ($waterUnpaid <= 0)
                continue;

            if ($overpaidAmount >= $waterUnpaid) {
                // Full payment
                WaterPayment::create([
                    'amount' => $waterUnpaid,
                    'paid_at' => $paymentDate ?? now(),
                    'payment_method' => $paymentMethod ?? 'Rent overpayment',
                    'reference_number' => $referenceNumber ?? null,
                    'payment_receipt' => null,
                    'water_bill_invoice_id' => $waterInvoice->id,
                    'tenant_id' => $tenant->id,
                    'recorded_by' => null,
                    'notes' => $overpaymentNote,

                ]);

                $waterInvoice->update([
                    'paid_amount' => $waterInvoice->paid_amount + $waterUnpaid,
                    'status' => PaymentStatusEnum::PAID,
                ]);

                logger()->info("Water invoice {$waterInvoice->id} fully paid with {$waterUnpaid}");
                $overpaidAmount -= $waterUnpaid;
            } else {
                // Partial payment
                WaterPayment::create([
                    'amount' => $overpaidAmount,
                    'paid_at' => $paymentDate ?? now(),
                    'payment_method' => $paymentMethod ?? 'Rent overpayment',
                    'reference_number' => $referenceNumber ?? null,
                    'payment_receipt' => null,
                    'water_bill_invoice_id' => $waterInvoice->id,
                    'tenant_id' => $tenant->id,
                    'recorded_by' => null,
                    'notes' => $overpaymentNote,
                ]);

                $waterInvoice->update([
                    'paid_amount' => $waterInvoice->paid_amount + $overpaidAmount,
                    'status' => PaymentStatusEnum::PARTIALLY_PAID,
                ]);

                logger()->info("Water invoice {$waterInvoice->id} partially paid with {$overpaidAmount}");
                $overpaidAmount = 0;
            }
        }

        return $overpaidAmount;
    }

    // Apply overpayment to other rent invoices for the same house
    protected function applyToRentInvoices(
        User $tenant,
        float $overpaidAmount,
        string $paymentMethod,
        ?string $referenceNumber,
        ?string $currentInvoiceId,
        string $houseId,
        string $overpaymentNote,
        ?\DateTime $paymentDate = null

    ): float {
        // Fetch pending/partially paid/overdue rent invoices for the same tenant and house
        // Exclude the current invoice that triggered this overpayment
        $rentInvoices = Invoice::where('tenant_id', $tenant->id)
            ->where('house_id', $houseId)
            ->whereIn('status', [PaymentStatusEnum::PENDING, PaymentStatusEnum::PARTIALLY_PAID, PaymentStatusEnum::OVERDUE])
            ->when($currentInvoiceId, function ($query) use ($currentInvoiceId) {
                return $query->where('id', '!=', $currentInvoiceId);
            })
            ->orderBy('created_at')
            ->get();

        logger()->info("Pending rent invoices for tenant {$tenant->id}, house {$houseId}: {$rentInvoices->count()} found");

        foreach ($rentInvoices as $rentInvoice) {
            if ($overpaidAmount <= 0)
                break;

            $rentUnpaid = $rentInvoice->balance_due;

            if ($rentUnpaid <= 0)
                continue;

            if ($overpaidAmount >= $rentUnpaid) {
                // Full payment - create payment record and update invoice
                Payment::create([
                    'amount' => $rentUnpaid,
                    'paid_at' => $paymentDate ?? now(),
                    'payment_method' => $paymentMethod ?? 'Overpayment redistribution',
                    'reference_number' => $referenceNumber ?? 'AUTO-OVERPAYMENT',
                    'tenant_id' => $tenant->id,
                    'payment_receipt' => null,
                    'invoice_id' => $rentInvoice->id,
                    'recorded_by' => null,
                    'landlord_id' => $rentInvoice->landlord_id,
                    'commission' => $rentInvoice->commission,
                    'property_id' => $rentInvoice->property_id,
                    'house_id' => $rentInvoice->house_id,
                    'status' => PaymentStatusEnum::PAID,
                    'notes' => $overpaymentNote,
                ]);

                $rentInvoice->pay($rentUnpaid);

                logger()->info("Rent invoice {$rentInvoice->id} fully paid with {$rentUnpaid} from overpayment");
                $overpaidAmount -= $rentUnpaid;
            } else {
                // Partial payment
                Payment::create([
                    'amount' => $overpaidAmount,
                    'paid_at' => $paymentDate ?? now(),
                    'payment_method' => $paymentMethod ?? 'Overpayment redistribution',
                    'reference_number' => $referenceNumber ?? 'AUTO-OVERPAYMENT',
                    'tenant_id' => $tenant->id,
                    'payment_receipt' => null,
                    'invoice_id' => $rentInvoice->id,
                    'recorded_by' => null,
                    'landlord_id' => $rentInvoice->landlord_id,
                    'commission' => $rentInvoice->commission,
                    'property_id' => $rentInvoice->property_id,
                    'house_id' => $rentInvoice->house_id,
                    'status' => PaymentStatusEnum::PAID,
                    'notes' => $overpaymentNote,
                ]);

                $rentInvoice->pay($overpaidAmount);

                logger()->info("Rent invoice {$rentInvoice->id} partially paid with {$overpaidAmount} from overpayment");
                $overpaidAmount = 0;
            }
        }

        return $overpaidAmount;
    }

    // Store remaining overpayment in tenant's overpayment record
    protected function storeRemainingOverpayment(User $tenant, float $amount): void
    {
        $overpayment = $tenant->overpayment;
        if ($overpayment) {
            $overpayment->update(['amount' => $overpayment->amount + $amount]);
        } else {
            $tenant->overpayment()->create(['amount' => $amount]);
        }
    }
}
