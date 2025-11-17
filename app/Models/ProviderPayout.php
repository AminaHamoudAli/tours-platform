<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderPayout extends Model
{
    // use HasFactory;
    protected $fillable = ['provider_id', 'amount', 'status', 'transaction_id'];

    public function provider() {
        return $this->belongsTo(Provider::class);
    }
}
