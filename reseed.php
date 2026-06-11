<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
\Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
\Illuminate\Support\Facades\DB::table('categories')->truncate();
\Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');\Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'CategorySeeder']);

// Seed vendor services
$vendors = \App\Models\VendorProfile::all();
foreach($vendors as $vendor) {
    if ($vendor->services()->count() == 0) {
        \App\Models\VendorService::create(['vendor_profile_id' => $vendor->id, 'name' => 'Paket Hemat', 'price' => 50000, 'description' => 'Layanan dasar']);
        \App\Models\VendorService::create(['vendor_profile_id' => $vendor->id, 'name' => 'Paket Standar', 'price' => 150000, 'description' => 'Layanan lengkap']);
    }
}

echo "Done\n";
