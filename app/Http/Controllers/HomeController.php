<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        if ($user->role === 'superadmin') {
            return redirect()->route('admin.dashboard');
        }
        
        if ($user->role === 'vendor') {
            return redirect()->route('vendor.dashboard');
        }
        $requests = ServiceRequest::where('customer_id', $user->id)->orderBy('created_at', 'desc')->get();
        return view('dashboard', compact('requests'));
    }
}
