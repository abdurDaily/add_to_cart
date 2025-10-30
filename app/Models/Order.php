<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'amount',
        'status',
    ];
    public function products(){
        return $this->hasMany(OrderProduct::class);
    }
}
