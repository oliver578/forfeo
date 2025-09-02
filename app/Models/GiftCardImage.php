<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiftCardImage extends Model
{
    use HasFactory;
    protected $fillable = ['giftcard_id', 'path'];

    public function giftcard()
    {
        return $this->belongsTo(GiftCard::class, 'giftcard_id');
    }
}
