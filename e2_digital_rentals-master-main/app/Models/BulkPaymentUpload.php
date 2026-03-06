<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BulkPaymentUpload extends Model
{
    protected $fillable = [
        'original_filename',
        'uploaded_by',
        'uploaded_at',
        'status',
        'total_rows',
        'created_at',
        'uploaded_at',
        'id'
    ];

    /**
     * A BulkPaymentUpload has many BulkPayments
     */
    public function payments()
    {
        return $this->hasMany(BulkPayment::class, 'upload_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Update the upload status based on payment statuses
     */
    public function updateStatus(): void
    {
        $totalPayments = $this->payments()->count();

        if ($totalPayments === 0) {
            $this->status = 'pending';
            $this->save();
            return;
        }

        $fullyAppliedCount = $this->payments()->where('status', 'fully_applied')->count();
        $partiallyAppliedCount = $this->payments()->where('status', 'partially_applied')->count();
        $pendingCount = $this->payments()->where('status', 'pending')->count();

        // All payments are fully applied
        if ($fullyAppliedCount === $totalPayments) {
            $this->status = 'completed';
        }
        // Some payments are applied (fully or partially)
        elseif ($fullyAppliedCount > 0 || $partiallyAppliedCount > 0) {
            $this->status = 'partially_completed';
        }
        // All payments are still pending
        else {
            $this->status = 'pending';
        }

        $this->save();
    }


}
