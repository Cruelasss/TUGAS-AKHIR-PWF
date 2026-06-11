<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorService extends Model
{
    protected $guarded = [];

    public function vendorProfile()
    {
        return $this->belongsTo(VendorProfile::class);
    }
}
