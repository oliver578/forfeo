<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
    public function giftcards()
    {
        return $this->belongsToMany(Giftcard::class, 'giftcard_order', 'order_id', 'giftcard_id')->withPivot(['quantity', 'price'])
            ->withTimestamps();
    }                                                                                       
}
