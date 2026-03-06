<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class WaterPayment extends Model
{
    use HasUlids;

    protected $guarded = [];

    protected $casts = [
        'paid_at' => 'date'
    ];
    protected $appends = [
        'property_id',
        'house_id',
        'landlord_id',
        'unit',
    ];

    public function invoice(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(WaterBillInvoice::class, 'water_bill_invoice_id');

    } 
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by', 'id')
            ->withDefault(['name' => 'System']);
    } 
    public function getPropertyIdAttribute()
    {
        return $this->invoice->property_id;
    }
    public function getHouseIdAttribute()
    {
        return $this->invoice->house_id;
    }
    public function getUnitAttribute()
    {
        return $this->invoice->house->name ?? 'N/A';
    }
    public function getLandlordIdAttribute()
    {
        return $this->invoice->property->landlord_id;
    }
    
}
