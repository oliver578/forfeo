<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{

    public function document() {
        return $this->hasOne(GiftCard::class);
    }
}
