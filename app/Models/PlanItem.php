<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanItem extends Model
{
    protected $fillable = ['plan_id', 'name']; // utile pour le seeding

    public function plan() {
        return $this->belongsTo(Plan::class);
    }
}

