<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

$req = Request::create('/vendor/register', 'POST', [
    'business_name' => 'Test',
    'description' => 'Test desc',
    'category_id' => 1,
    'subcategory_id' => 1,
    'province' => '31',
    'city' => '3171',
    'district' => '3171010',
    'sub_district' => '3171010001',
    'phone' => '0812345678',
    'address' => 'Test Address'
]);

$user = User::first();
Auth::login($user);
app('App\Http\Controllers\VendorRegistrationController')->store($req);
