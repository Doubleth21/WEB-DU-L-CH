<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['fullname','phone','email','id_number'];

    public function bookings() {
        return $this->hasMany(BookingCustomer::class);
    }
}
