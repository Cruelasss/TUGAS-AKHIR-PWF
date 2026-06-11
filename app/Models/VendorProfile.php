<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorProfile extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->hasMany(VendorService::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function getAverageRatingAttribute()
    {
        return $this->ratings()->avg('score') ?? 0;
    }

    public function getCityNameAttribute()
    {
        $city = \Laravolt\Indonesia\Models\City::where('code', $this->city)->first();
        return $city ? $city->name : $this->city;
    }

    public function getProvinceNameAttribute()
    {
        $province = \Laravolt\Indonesia\Models\Province::where('code', $this->province)->first();
        return $province ? $province->name : $this->province;
    }
}
