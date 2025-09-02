<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'image',
    ];
    public function partners() {
        return $this->hasMany(Partner::class);
    } 
    public function giftCards() {
        return $this->hasManyThrough(GiftCard::class, Partner::class);
    } 
}
