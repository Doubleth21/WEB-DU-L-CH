<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingCustomer extends Model
{
    public $timestamps = false;

    protected $fillable = ['booking_id','customer_id','checkin_status'];

    public function booking() {
        return $this->belongsTo(Booking::class);
    }

    public function customer() {
        return $this->belongsTo(Customer::class);
    }
}
