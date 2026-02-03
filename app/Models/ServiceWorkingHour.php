<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceWorkingHour extends Model
{
    protected $fillable = ['service_id', 'day_of_week', 'open_time', 'close_time', 'is_working'];

    public function service()
    {
        return $this->belongsTo(Services::class, 'service_id');
    }
}
