<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VendorService;
use Illuminate\Support\Facades\Auth;

class VendorServiceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string'
        ]);

        $vendorProfile = Auth::user()->vendorProfile;
        if (!$vendorProfile) {
            return back()->with('error', 'Profil mitra tidak ditemukan.');
        }

        VendorService::create([
            'vendor_profile_id' => $vendorProfile->id,
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description
        ]);

        return back()->with('success', 'Jasa berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $vendorProfile = Auth::user()->vendorProfile;
        if (!$vendorProfile) {
            return back()->with('error', 'Profil mitra tidak ditemukan.');
        }

        $service = VendorService::where('vendor_profile_id', $vendorProfile->id)->findOrFail($id);
        $service->delete();

        return back()->with('success', 'Jasa berhasil dihapus.');
    }
}
