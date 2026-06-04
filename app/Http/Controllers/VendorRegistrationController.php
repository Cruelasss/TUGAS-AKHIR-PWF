<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VendorRegistrationController extends Controller
{
    public function create()
    {
        $provinces = \Laravolt\Indonesia\Models\Province::all();
        return view('vendor.register', compact('provinces'));
    }

    public function store(Request $request)
    {
        // 1. Simpan Profil Vendor
        \App\Models\VendorProfile::create([
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'business_name' => $request->business_name,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id ?? 1,
            'province' => $request->province,
            'city' => $request->city,
            'district' => $request->district,
            'sub_district' => $request->sub_district,
            'phone_number' => $request->phone,
            'full_address' => $request->address,
            'status' => 'pending', // Menunggu verifikasi Superadmin
        ]);

        // 2. Ubah Role User menjadi Vendor
        $user = \Illuminate\Support\Facades\Auth::user();
        $user->role = 'vendor';
        $user->save();

        // 3. Arahkan ke Dashboard Vendor (yang akan otomatis menampilkan halaman Pending Verification)
        return redirect()->route('vendor.dashboard')->with('success', 'Pendaftaran Mitra berhasil! Menunggu verifikasi admin.');
    }
}
