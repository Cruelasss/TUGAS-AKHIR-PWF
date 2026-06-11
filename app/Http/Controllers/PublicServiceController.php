<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Auth;

class PublicServiceController extends Controller
{
    public function search(Request $request)
    {
        $request->validate([
            'category' => 'required|exists:categories,id',
            'location' => 'nullable|string'
        ]);
        
        return redirect()->route('jasa.show', ['id' => $request->category, 'location' => $request->location]);
    }

    public function show($id, Request $request)
    {
        $category = Category::findOrFail($id);
        $location = $request->query('location', '');
        
        // Find approved vendors matching the category and location
        $vendorsQuery = \App\Models\VendorProfile::where('status', 'approved')
            ->where('category_id', $category->id);
            
        if (!empty($location)) {
            $cityCodes = \Laravolt\Indonesia\Models\City::where('name', 'like', "%{$location}%")->pluck('code')->toArray();
            $provinceCodes = \Laravolt\Indonesia\Models\Province::where('name', 'like', "%{$location}%")->pluck('code')->toArray();

            $vendorsQuery->where(function($q) use ($location, $cityCodes, $provinceCodes) {
                // Keep the literal search just in case
                $q->where('province', 'like', "%{$location}%")
                  ->orWhere('city', 'like', "%{$location}%");

                // Search by region codes from Laravolt
                if (!empty($provinceCodes)) {
                    $q->orWhereIn('province', $provinceCodes);
                }
                if (!empty($cityCodes)) {
                    $q->orWhereIn('city', $cityCodes);
                }
            });
        }
        
        $vendors = $vendorsQuery->get();

        return view('public.service_detail', compact('category', 'location', 'vendors'));
    }

    public function showVendor($id)
    {
        $vendor = \App\Models\VendorProfile::with('services', 'ratings.user')->findOrFail($id);
        return view('public.vendor_detail', compact('vendor'));
    }

    public function prepareCheckout(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'vendor_id' => 'required',
            'selected_services_json' => 'required|json',
            'total_price' => 'required|numeric'
        ]);

        $selectedServices = json_decode($request->selected_services_json, true);

        if (empty($selectedServices)) {
            return back()->with('error', 'Silakan pilih setidaknya satu layanan.');
        }

        // Save the chosen date/time and cart items in session
        $request->session()->put('booking', [
            'category_id' => $request->category_id,
            'vendor_id' => $request->vendor_id,
            'selected_services' => $selectedServices,
            'date' => $request->date ?? date('Y-m-d'),
            'total_price' => $request->total_price,
            'location' => $request->location ?? 'Indonesia',
        ]);

        return redirect()->route('checkout');
    }

    public function checkout(Request $request)
    {
        if (!$request->session()->has('booking')) {
            return redirect()->route('home');
        }

        $booking = $request->session()->get('booking');
        $category = Category::find($booking['category_id']);
        $vendor = \App\Models\VendorProfile::find($booking['vendor_id']);
        
        return view('public.checkout', compact('booking', 'category', 'vendor'));
    }

    public function processCheckout(Request $request)
    {
        // 1. Validate Form
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'whatsapp' => 'required',
            'location' => 'required',
            'address' => 'required',
            'notes' => 'nullable'
        ]);

        $booking = $request->session()->get('booking');
        $booking['contact'] = $request->except('_token');
        $request->session()->put('booking', $booking);

        if (!Auth::check()) {
            return redirect()->route('login')->with('warning', 'Silakan Masuk atau Daftar untuk memproses pesanan dan membayar menggunakan Saldo Anda.');
        }

        // Auto process the session into an active order
        return redirect()->route('requests.store.direct');
    }
}
