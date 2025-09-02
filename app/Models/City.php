<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class City extends Model

{
    use HasFactory;
    protected $fillable = ['name'];



    public function partners()
    {
        return $this->hasMany(Partner::class);
    }
    //Relation avec GiftCards via Partners
    public function giftCards()
    {
        return $this->hasManyThrough(GiftCard::class, Partner::class);
    }
}
