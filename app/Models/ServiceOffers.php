<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceOffers extends Model
{
    protected $fillable = ['name', 'duration', 'service_id'];

    public function service()
    {
        return $this->belongsTo(Services::class);
    }
}
