<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $guarded = [];

    public function concert(){
        return $this->belongsTo(Concert::class);
    }

    public function paidOrders(){
        return $this->hasMany(Order::class)->where('status', 'paid');
    }

}
