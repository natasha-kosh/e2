<?php

namespace App\Models;

use App\Enums\HouseStatusEnum;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class House extends Model
{
    use HasUlids, LogsActivity;

    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'amenities' => 'array',
        'images' => 'array',

    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'description', 'rent', 'status', 'commission', 'deposit', 'electricity_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class)->withTrashed();
    }

    public function lease(): HasOne
    {
        return $this->hasOne(Lease::class)
            ->ofMany([
                'id' => 'max',
            ], function ($query) {
                $query->whereNull('deleted_at');
            });


    }

    public function waterReadings(): HasMany
    {
        return $this->hasMany(WaterReading::class);
    }

    public function latestWaterReading(): HasOne
    {
        return $this->hasOne(WaterReading::class)->ofMany('reading_date', 'max');

    }

    public function landlord(): BelongsTo
    {
        return $this->belongsTo(User::class, 'landlord_id', 'id');
    }
    public function caretaker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'caretaker_id', 'id');
    }
    //getter to get house_status based on HOUSE_STATUS enum
    public function getHouseStatusAttribute(): string
    {
        return HouseStatusEnum::from($this->status)->name;
    }

}
