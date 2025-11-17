<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class ProviderDocument extends Model
{
    protected $fillable = ['provider_id', 'document_type', 'file_path'];

    public function provider() {
        return $this->belongsTo(Provider::class);
    }
}
