<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    protected $fillable = ['user_id', 'company_name', 'phone', 'address', 'is_approved'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function tours() {
        return $this->hasMany(Tour::class);
    }

    public function documents() {
        return $this->hasMany(ProviderDocument::class);
    }

    public function payouts() {
        return $this->hasMany(ProviderPayout::class);
    }
}

