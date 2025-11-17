<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CancellationPolicy extends Model
{
    protected $fillable = ['tour_id', 'policy_name', 'description', 'days_before', 'refund_percentage'];

    public function tour() {
        return $this->belongsTo(Tour::class);
    }
}
