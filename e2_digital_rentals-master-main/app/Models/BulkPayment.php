<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BulkPayment extends Model
{
    protected $fillable = [
        'payment_date',
        'amount',
        'payment_method',
        'house_no',
        'transaction_reference',
        'notes',
        'uploaded_by',
        'uploaded_at',
        'upload_id',
        'applied_amount',
        'applied_at',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
        'applied_amount' => 'decimal:2',
        'uploaded_at' => 'datetime',
        'applied_at' => 'datetime',
    ];



    /**
     * A BulkPayment belongs to a BulkPaymentUpload
     */
    public function upload()
    {
        return $this->belongsTo(BulkPaymentUpload::class, 'upload_id');
    }

    /**
     * A BulkPayment belongs to the user who uploaded it
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function invoices(): BelongsToMany
    {
        return $this->belongsToMany(Invoice::class, 'bulk_payment_invoice')
            ->withPivot('payment_id', 'amount_applied', 'applied_by')
            ->withTimestamps();
    }

    public function waterInvoices(): BelongsToMany
    {
        return $this->belongsToMany(WaterBillInvoice::class, 'bulk_payment_water_invoices')
            ->withPivot('payment_id', 'amount_applied', 'applied_by')
            ->withTimestamps();
    }

    public function payments(): BelongsToMany
    {
        return $this->belongsToMany(Payment::class, 'bulk_payment_invoice')
            ->withPivot('invoice_id', 'amount_applied', 'applied_by')
            ->withTimestamps();
    }

    // Helper methods
    public function remainingAmount(): float
    {
        return $this->amount - $this->applied_amount;
    }

    public function isFullyApplied(): bool
    {
        return $this->applied_amount >= $this->amount;
    }

    public function isPartiallyApplied(): bool
    {
        return $this->applied_amount > 0 && $this->applied_amount < $this->amount;
    }

    public function isPending(): bool
    {
        return $this->applied_amount == 0;
    }

    public function updateStatus(): void
    {
        if ($this->isFullyApplied()) {
            $this->status = 'fully_applied';
            $this->applied_at = now();
        } elseif ($this->isPartiallyApplied()) {
            $this->status = 'partially_applied';
        } else {
            $this->status = 'pending';
            $this->applied_at = null;
        }
        $this->save();
    }


}
