<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['user_id','tour_id','seats_booked','total_price','status'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function tour() {
        return $this->belongsTo(Tour::class);
    }

    public function payment() {
        return $this->hasOne(Payment::class);
    }

    public function logs() {
        return $this->hasMany(BookingLog::class);
    }
}

