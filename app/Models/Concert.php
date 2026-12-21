<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Concert extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['date' => 'datetime'];
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function venue(){
        return $this->belongsTo(Venue::class);
    }

    public function tickets(){
        return $this->hasMany(Ticket::class);
    }
}
