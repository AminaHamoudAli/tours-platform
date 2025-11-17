<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourImage extends Model
{
    protected $fillable = ['tour_id','path','caption','is_main'];

    public function tour() {
        return $this->belongsTo(Tour::class);
    }
}

