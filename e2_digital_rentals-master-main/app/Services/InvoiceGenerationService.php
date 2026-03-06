<?php

namespace App\Services;

use App\Enums\NotificationType;
use App\Enums\PaymentStatusEnum;
use App\Models\Invoice;
use App\Models\Lease;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InvoiceGenerationService
{
    private const CHUNK_SIZE = 100;

    private SmsNotificationService $smsNotificationService;

    public function __construct(SmsNotificationService $smsNotificationService)
    {
        $this->smsNotificationService = $smsNotificationService;
    }

    /**
     * @throws \Exception
     */
    public function generateInvoices(?string $date = null): \Illuminate\Support\Collection
    {
        $currentDate = $date ? now()->parse($date) : now();
        $generatedInvoices = collect();

        try {
            $eligibleLeases = $this->getEligibleLeases($currentDate);
            $this->processLeases($eligibleLeases, $currentDate, $generatedInvoices);
            return $generatedInvoices;
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    private function getEligibleLeases(Carbon $currentDate): Collection
    {
        return Lease::query()
            ->with(['tenant.overpayment', 'bills'])
            ->where('invoice_generation_day', $currentDate->day)
            ->where(function ($query) use ($currentDate) {
                $query->whereNull('last_invoice_date')
                    ->orWhere(function ($query) use ($currentDate) {
                        $query->whereNotNull('last_invoice_date')
                            ->where(function ($query) use ($currentDate) {
                                // Check for each possible rent cycle
                                $query->orWhere(function ($q) use ($currentDate) {
                                    $q->where('rent_cycle', 1)
//                                        ->whereDate('last_invoice_date', '<=', $currentDate->copy()->subMonth());
                                        ->whereBetween('last_invoice_date', [
                                            $currentDate->copy()->subMonths(1)->startOfMonth(),
                                            $currentDate->copy()->subMonths(1)->endOfMonth()
                                        ]);
                                })
                                    ->orWhere(function ($q) use ($currentDate) {
                                        $q->where('rent_cycle', 2)
//                                            ->whereDate('last_invoice_date', '<=', $currentDate->copy()->subMonths(2));
                                            ->whereBetween('last_invoice_date', [
                                                $currentDate->copy()->subMonths(2)->startOfMonth(),
                                                $currentDate->copy()->subMonths(2)->endOfMonth()
                                            ]);

                                    })
                                    ->orWhere(function ($q) use ($currentDate) {
                                        $q->where('rent_cycle', 3)
//                                            ->whereDate('last_invoice_date', '<=', $currentDate->copy()->subMonths(3));
                                            ->whereBetween('last_invoice_date', [
                                                $currentDate->copy()->subMonths(3)->startOfMonth(),
                                                $currentDate->copy()->subMonths(3)->endOfMonth()
                                            ]);
                                    })
                                    ->orWhere(function ($q) use ($currentDate) {
                                        $q->where('rent_cycle', 4)
//                                            ->whereDate('last_invoice_date', '<=', $currentDate->copy()->subMonths(4));
                                            ->whereBetween('last_invoice_date', [
                                                $currentDate->copy()->subMonths(4)->startOfMonth(),
                                                $currentDate->copy()->subMonths(4)->endOfMonth()
                                            ]);
                                    })
                                    ->orWhere(function ($q) use ($currentDate) {
                                        $q->where('rent_cycle', 6)
//                                            ->whereDate('last_invoice_date', '<=', $currentDate->copy()->subMonths(6));
                                            ->whereBetween('last_invoice_date', [
                                                $currentDate->copy()->subMonths(6)->startOfMonth(),
                                                $currentDate->copy()->subMonths(6)->endOfMonth()
                                            ]);
                                    })
                                    ->orWhere(function ($q) use ($currentDate) {
                                        $q->where('rent_cycle', 12)
//                                            ->whereDate('last_invoice_date', '<=', $currentDate->copy()->subMonths(12));
                                            ->whereBetween('last_invoice_date', [
                                                $currentDate->copy()->subMonths(12)->startOfMonth(),
                                                $currentDate->copy()->subMonths(12)->endOfMonth()
                                            ]);
                                    });
                            });
                    });
            })
            ->get();
    }

    private function processLeases(Collection $leases, Carbon $currentDate, Collection $generatedInvoices): void
    {
        $leases->chunk(self::CHUNK_SIZE)->each(function ($chunk) use ($currentDate, $generatedInvoices) {
            foreach ($chunk as $lease) {
                $invoice = $this->processLease($lease, $currentDate);
                if ($invoice) {
                    $generatedInvoices->push($invoice);
                    // Update the last invoice date after successful generation
                    $lease->update(['last_invoice_date' => $currentDate]);
                }
            }
        });
    }

    private function processLease(Lease $lease, $currentDate): ?Invoice
    {
        return DB::transaction(function () use ($lease, $currentDate) {
            $invoice = $this->createInvoice($lease, $currentDate);
            $this->handleOverpayment($lease, $invoice);
            $this->notifyTenant($lease, $invoice);

            return $invoice;
        });
    }

    private function createInvoice(Lease $lease, $currentDate): Invoice
    {
        return Invoice::create([
            'amount' => $lease->rent,
            'bills_amount' => $lease->bills->sum('amount'),
            'tenant_id' => $lease->tenant_id,
            'property_id' => $lease->property_id,
            'house_id' => $lease->house_id,
            'lease_reference' => $lease->lease_id,
            'status' => PaymentStatusEnum::PENDING->value,
            'bills' => $this->formatBills($lease->bills),
            'invoice_date' => $currentDate,
            'lease_id' => $lease->id,
            'invoice_notes' => $lease->invoice_notes,
        ]);
    }

    private function formatBills(Collection $bills): array
    {
        return $bills->map(fn($bill) => [
            'name' => $bill->name,
            'amount' => $bill->amount,
        ])->toArray();
    }

    private function handleOverpayment(Lease $lease, Invoice $invoice): void
    {
        $totalAmount = $invoice->amount + $invoice->bills_amount;
        $overpayment = $lease->tenant->overpayment?->amount ?? 0;

        if ($overpayment <= 0) {
            return;
        }

        if ($overpayment >= $totalAmount) {
            $this->handleFullPayment($invoice, $lease, $totalAmount, $overpayment);
        } else {
            $this->handlePartialPayment($invoice, $lease, $overpayment);
        }
    }

    private function handleFullPayment(Invoice $invoice, Lease $lease, float $totalAmount, float $overpayment): void
    {
        $invoice->update([
            'paid_amount' => $totalAmount,
            'status' => PaymentStatusEnum::PAID->value,
        ]);

        $lease->tenant->overpayment->update([
            'amount' => $overpayment - $totalAmount,
        ]);
    }

    private function handlePartialPayment(Invoice $invoice, Lease $lease, float $overpayment): void
    {
        $invoice->update([
            'paid_amount' => $overpayment,
            'status' => PaymentStatusEnum::PARTIALLY_PAID->value,
        ]);

        $lease->tenant->overpayment->update([
            'amount' => 0,
        ]);
    }

    private function notifyTenant(Lease $lease, Invoice $invoice): void
    {

        $emailData = [
            'invoice_amount' => setting('currency_symbol') . ' ' . number_format($invoice->balance_due, 2),
            'invoice_id' => $invoice->invoice_id
        ];

        $smsData = [
            'tenant_name' => $lease->tenant?->name,
            'invoice_number' => $invoice->invoice_id,
            'amount' => setting('currency_symbol') . ' ' . number_format($invoice->balance_due, 2),
            'service_period' => $invoice->invoice_date?->toDateString(),
            'due_date' => $invoice->invoice_date?->toDateString(),
        ];

//        $lease->tenant->notify(new NewInvoiceNotification($emailData));
//
        try {
            $this->smsNotificationService->sendNotification(
                type: NotificationType::INVOICE_GENERATED->value,
                data: $smsData,
                phoneNumber: $lease->tenant?->phone_number
            );
        } catch (\Exception $exception) {
            \Log::error('SMS sending failed invoice generated notification: ' . $exception->getMessage());
        }


    }


    /**
     * @throws \Exception
     */
    public function generateSingleInvoice(Lease $lease, Carbon $invoiceDate): Invoice
    {
//        if (!$this->isValidInvoiceDate($lease, $invoiceDate)) {
//            throw new \Exception(
//                "Invalid invoice date. Next valid date would be: " .
//                $this->calculateNextValidInvoiceDate($lease)->format('Y-m-d')
//            );
//        }

        return DB::transaction(function () use ($lease, $invoiceDate) {
            $invoice = $this->createInvoice($lease, $invoiceDate);
            $this->handleOverpayment($lease, $invoice);

            // Update the last invoice date
            $lease->update(['last_invoice_date' => $invoiceDate]);

            return $invoice;
        });
    }

    private function isValidInvoiceDate(Lease $lease, Carbon $invoiceDate): bool
    {
        if (!$lease->latestInvoice) {
            return true;
        }

        $minimumNextDate = $lease->latestInvoice->invoice_date
            ->copy()
            ->addMonths($lease->rent_cycle)
            ->startOfDay();

        return $invoiceDate->startOfDay()->greaterThanOrEqualTo($minimumNextDate);
    }

    private function calculateNextValidInvoiceDate(Lease $lease): Carbon
    {
        if (!$lease->last_invoice_date) {
            return Carbon::parse($lease->start_date)
                ->startOfMonth()
                ->day($lease->invoice_generation_day);
        }

        return $lease->latestInvoice->invoice_date
            ->copy()
            ->addMonths($lease->rent_cycle)
            ->setDay($lease->invoice_generation_day);
    }



}
