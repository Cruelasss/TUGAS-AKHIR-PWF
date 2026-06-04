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

        // Show open requests to vendor
        $requests = ServiceRequest::where('status', 'open')->orderBy('created_at', 'desc')->get();
        return view('vendor.dashboard', compact('requests'));
    }
}
