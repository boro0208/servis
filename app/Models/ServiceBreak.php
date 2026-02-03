<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceBreak extends Model
{
    protected $fillable = ['service_id', 'day_of_week', 'break_start', 'break_end'];

    public function service()
    {
        return $this->belongsTo(Services::class, 'service_id');
    }
}
