<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceException extends Model
{
    protected $fillable = ['service_id', 'exception_date', 'is_closed'];

    public function service()
    {
        return $this->belongsTo(Services::class, 'service_id');
    }
}
