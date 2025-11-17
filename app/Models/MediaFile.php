<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaFile extends Model
{
       use HasFactory;
    protected $fillable = ['file_name','path','type','disk','uploaded_by'];

    public function uploader() {
        return $this->belongsTo(User::class,'uploaded_by');
    }
}
