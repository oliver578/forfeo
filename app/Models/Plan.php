<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'monthly_price',
        'yearly_price',
        'is_active',
        'is_popular',
        'stripe_price_id',
        'commission_rate',
    ];
    public function items() {
        return $this->hasMany(PlanItem::class);
    }
}
