<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Tour extends Model
{
    protected $fillable = [
        'provider_id','title_ar','title_en','description_ar','description_en',
        'price','max_capacity','start_date','end_date','status'
    ];

    public function provider() {
        return $this->belongsTo(Provider::class);
    }

    public function images() {
        return $this->hasMany(TourImage::class);
    }

    public function reviews() {
        return $this->hasMany(TourReview::class);
    }

    public function bookings() {
        return $this->hasMany(Booking::class);
    }

    public function cancellationPolicy() {
        return $this->hasOne(CancellationPolicy::class);
    }
}
