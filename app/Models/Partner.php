<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Jetstream\HasTeams;
use Laravel\Cashier\Billable;
use Laravel\Sanctum\HasApiTokens;


class Partner extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use Billable;
    use HasFactory;
    use HasProfilePhoto;
    use HasTeams;
    use Notifiable;
    use TwoFactorAuthenticatable;


    protected $fillable = [
        'name',
        'slug',
        'company_name',
        'logo',
        'description',
        'website',
        'email',
        'phone',
        'address',
        'city_id',
        'password',
        'stripe_account_id',
    ];
    

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function giftCards()
    {
        return $this->hasMany(GiftCard::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
    
    public function sponsor()
    {
        return $this->hasMany(Manager::class, 'sponsor_id');
    }

    public function scopeActive($query)
    {
        return $query->where('email_verified_at', '!=', null)
                     ->where('validated', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('email_verified_at', null)
                     ->orWhere('validated', false);
    }

    public function getStatusAttribute(): string
    {
        return $this->email_verified_at !== null ? 'active' : 'inactive';
    }


    // Spécifie la clé étrangère pour les souscriptions
    public function subscription()
{
    return $this->hasOne(Subscription::class)->latestOfMany();
}

    // Spécifie à Cashier la clé étrangère personnalisée
    public function getBillableForeignKey()
    {
        return 'partner_id';
    }

    public function hasFeature(string $feature): bool
{
    $subscription = $this->subscription
        ->whereNull('ends_at') // abonnement actif
        ->latest()
        ->first();

    if (!$subscription || !$subscription->plan) {
        return false;
    }

    return $subscription->plan->items()->where('name', $feature)->exists();
}
public function getCommissionRate(): float
{
    $subscription = $this->subscriptions()
        ->whereNull('ends_at')
        ->latest()
        ->first();

    if ($subscription && $subscription->plan) {
        return $subscription->plan->commission_rate;
    }

    // Par défaut si pas d’abonnement
    return 20.0; 
}
}
