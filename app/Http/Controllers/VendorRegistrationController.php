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
        $ktpPath = $request->hasFile('ktp_file') ? $request->file('ktp_file')->store('vendor_docs', 'public') : null;
        $ktpSelfiePath = $request->hasFile('ktp_selfie_file') ? $request->file('ktp_selfie_file')->store('vendor_docs', 'public') : null;
        $skckPath = $request->hasFile('skck_file') ? $request->file('skck_file')->store('vendor_docs', 'public') : null;
        $domicilePath = $request->hasFile('domicile_file') ? $request->file('domicile_file')->store('vendor_docs', 'public') : null;
        $kkPath = $request->hasFile('kk_file') ? $request->file('kk_file')->store('vendor_docs', 'public') : null;
        $logoPath = $request->hasFile('logo') ? $request->file('logo')->store('vendor_docs', 'public') : null;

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
            'logo_path' => $logoPath,
            'ktp_path' => $ktpPath,
            'ktp_selfie_path' => $ktpSelfiePath,
            'skck_path' => $skckPath,
            'domicile_path' => $domicilePath,
            'kk_path' => $kkPath,
        ]);

        // 2. Ubah Role User menjadi Vendor
        $user = \Illuminate\Support\Facades\Auth::user();
        $user->role = 'vendor';
        $user->save();

        // 3. Arahkan ke Dashboard Vendor (yang akan otomatis menampilkan halaman Pending Verification)
        return redirect()->route('vendor.dashboard')->with('success', 'Pendaftaran Mitra berhasil! Menunggu verifikasi admin.');
    }
}
