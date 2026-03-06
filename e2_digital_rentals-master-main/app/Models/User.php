<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\WelcomeNotification\ReceivesWelcomeNotification;

class User extends Authenticatable implements HasLocalePreference
{
    use HasApiTokens, HasFactory, Notifiable, ReceivesWelcomeNotification, HasRoles;
    use HasUuids;

    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password_changed_at' => 'datetime',
    ];

    protected $appends = ['initials'];


//    protected function initials(): Attribute
//    {
//        return Attribute::make(
//            get: function () {
//                $name = $this->name;
//                $words = explode(' ', $name);
//                $initials = '';
//                foreach ($words as $w) {
//                    $initials .= $w[0];
//                }
//
//                return strtoupper($initials);
//            });
//    }

    public function leases(): HasMany
    {
        return $this->hasMany(Lease::class, 'tenant_id', 'id');
    }

    public function all_leases(): HasMany
    {
        return $this->hasMany(Lease::class, 'tenant_id', 'id')->withTrashed()->oldest('deleted_at');

    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'landlord_id', 'id');
    }

    public function rent_invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'tenant_id', 'id');

    }

    public function houses(): HasMany
    {
        return $this->hasMany(House::class, 'landlord_id', 'id');
    }

    //tenant has one overpayment
    public function overpayment(): HasOne
    {
        return $this->hasOne(Overpayment::class, 'tenant_id', 'id');
    }

    //user has many login activities
    public function loginActivities(): HasMany
    {
        return $this->hasMany(LoginActivity::class, 'user_id', 'id');
    }

    //user has many identities
    public function identities(): HasMany
    {
        return $this->hasMany(IdentityDocument::class, 'tenant_id', 'id');
    }

    public function getInitialsAttribute(): string
    {
        $name = explode(' ', $this->name);
        if (count($name) == 1) {
            return strtoupper(mb_substr($name[0], 0, 1));
        }
        return strtoupper(mb_substr($name[0], 0, 1) . mb_substr($name[1], 0, 1));
    }

    //get preferred locale attribute
    public function getPreferredUserLocaleAttribute(): string
    {
        return $this->attributes['preferred_locale'] ?? 'en';
    }

    public function routeNotificationForSms(): string
    {
        return $this->country_code . $this->phone;
    }

    public function getFullNameAttribute(): string
    {
        return $this->name . ' ' . $this->last_name;
    }

    public function getPhoneNumberAttribute(): string
    {
        return $this->country_code . $this->phone;

    }

    public function getOutstandingBalanceAttribute()
    {

        $total = 0;
        foreach ($this->rent_invoices as $invoice) {
            $total += $invoice->balance_due;
        }
        foreach ($this->waterInvoices as $invoice) {
            
            $total += $invoice->balance_due;
        }
        return $total;


    }


    public function preferredLocale()
    {

        return $this->preferred_user_locale;
    }

    public function waterInvoices(): HasMany
    {
        return $this->hasMany(WaterBillInvoice::class, 'tenant_id', 'id');
    }

}
