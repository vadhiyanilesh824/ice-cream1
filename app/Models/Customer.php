<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
       protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'mobile_no',
        'address'];


    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
