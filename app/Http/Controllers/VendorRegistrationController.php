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
        // TODO: Validate and store vendor profile
        return redirect()->route('dashboard')->with('success', 'Profile vendor berhasil dibuat.');
    }
}
