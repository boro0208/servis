<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    protected  $fillable = ['user_id', 'name', 'description', 'location'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function serviceOffers()
    {
        return $this->hasMany(ServiceOffers::class, 'service_id');
    }

    public function serviceWorkingHours()
    {
        return $this->hasMany(ServiceWorkingHour::class, 'service_id');
    }

    public function serviceBreaks()
    {
        return $this->hasMany(ServiceBreak::class, 'service_id');
    }

    public function serviceExceptions()
    {
        return $this->hasMany(ServiceException::class, 'service_id');
    }
}
