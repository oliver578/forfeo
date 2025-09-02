<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiftCard extends Model
{
    use HasFactory;
    protected $table = 'giftcards';
    
    protected $fillable = [
        'title',
        'description',
        'old_price',
        'price',
        'quantity',
        'expires_at',
        'is_active',
        'document_id',
        'partner_id',
        'commission_amount',
        'net_revenue'
    ];

    protected $casts = [
        'old_price' => 'decimal:2',
        'price' => 'decimal:2',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    
    public function getAfricanPrice(): string
    {
        return str_replace('.', ',', $this->price) . ' $';
    }

    public function getOldAfricanPrice(): string
    {
        return str_replace('.', ',', $this->old_price) . ' $';
    }

    // Accesseur pour calculer la remise
    public function getDiscountPercentageAttribute()
    {
        if ($this->old_price > 0) {
            return round((($this->old_price - $this->price) / $this->old_price) * 100);
        }
        return 0;
    }

    // Accesseur pour vérifier si la carte est expirée
    public function getIsExpiredAttribute()
    {
        return $this->expires_at && Carbon::now()->gt($this->expires_at);
    }

    // Accesseur pour le statut d'affichage
    public function getStatusAttribute()
    {
        if (!$this->is_active) return 'Inactif';
        if ($this->is_expired) return 'Expiré';
        if ($this->quantity == 0) return 'Rupture de stock';
        return 'Disponible';
    }

    // pour les cartes actives
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // pour les cartes non expirées
    public function scopeNotExpired($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', Carbon::now());
        });
    }

    // pour les cartes disponibles (en stock)
    public function scopeInStock($query)
    {
        return $query->where('quantity', '>', 0);
    }

    // pour les cartes disponibles à la vente
    public function scopeAvailable($query)
    {
        return $query->active()->notExpired()->inStock();
    }


    public function document() {
        return $this->belongsTo(Document::class);
    }
    
    public function partner() {
        return $this->belongsTo(Partner::class);
    }

    public function scopePartnerValidated($query) {
       return $query->whereHas('partner', function ($query) {
        $query->where('validated', true);
    });
    }

    public function images() {
        return $this->hasMany(GiftCardImage::class, 'giftcard_id');
    }
    public function getImageAttribute()
    {
        $firstImage = $this->images->first();
        return $firstImage ? bucket($firstImage->path) : asset('assets/img/default-image.jpg');
    }
    public function calculateCommission(): float
    {
        $commissionRate = $this->partner->getCommissionRate();
        return $this->price * ($commissionRate / 100);
    }

    public function calculateNetRevenue(): float
    {
        return $this->price - $this->calculateCommission();
    }
}
