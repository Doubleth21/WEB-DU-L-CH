<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id','schedule_id','total_price','status','payment_status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function schedule() {
        return $this->belongsTo(Schedule::class);
    }

    public function customers() {
        return $this->hasMany(BookingCustomer::class);
    }

    public function payments() {
        return $this->hasMany(Payment::class);
    }

    public function feedback() {
        return $this->hasOne(Feedback::class);
    }
}
