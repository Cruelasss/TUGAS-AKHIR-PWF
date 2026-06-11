<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Auth;

class VendorDashboardController extends Controller
{
    public function index()
    {
        $vendorProfile = Auth::user()->vendorProfile;
        
        if (!$vendorProfile) {
            return redirect()->route('vendor.register');
        }

        if ($vendorProfile->status !== 'approved') {
            return view('vendor.pending_verification', compact('vendorProfile'));
        }

        // Show jobs assigned to this vendor (accepted quotations)
        $activeJobs = ServiceRequest::whereHas('quotations', function($q) use ($vendorProfile) {
            $q->where('vendor_profile_id', $vendorProfile->id)->where('status', 'accepted');
        })->orderBy('created_at', 'desc')->get();

        $services = $vendorProfile->services;

        return view('vendor.dashboard', compact('activeJobs', 'services', 'vendorProfile'));
    }
}
