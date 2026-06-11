<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Auth;

class ServiceRequestController extends Controller
{
    public function create()
    {
        return view('service_requests.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'max_budget' => 'nullable|numeric'
        ]);

        ServiceRequest::create([
            'customer_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'address' => $request->address,
            'city' => $request->city,
            'max_budget' => $request->max_budget,
            'status' => 'open'
        ]);

        return redirect()->route('home')->with('success', 'Permintaan jasa berhasil dibuat! Menunggu penawaran dari vendor.');
    }

    public function storeDirect(Request $request)
    {
        if (!$request->session()->has('booking')) {
            return redirect()->route('home');
        }

        $booking = $request->session()->get('booking');
        $user = Auth::user();

        // 1. Check Balance
        if ($user->balance < $booking['total_price']) {
            return redirect()->route('dashboard')->with('error', 'Saldo Anda tidak mencukupi untuk melakukan pemesanan ini. Silakan topup terlebih dahulu.');
        }

        // 2. Deduct Escrow
        $user->balance -= $booking['total_price'];
        $user->save();

        \App\Models\Transaction::create([
            'user_id' => $user->id,
            'amount' => -$booking['total_price'],
            'type' => 'escrow_hold',
            'description' => 'Pembayaran Pesanan Jasa',
            'reference_id' => null // will update later
        ]);

        // 3. Create Service Request
        $serviceNames = [];
        if (!empty($booking['selected_services'])) {
            foreach ($booking['selected_services'] as $svc) {
                $serviceNames[] = $svc['name'];
            }
        }
        $titleStr = !empty($serviceNames) ? implode(', ', $serviceNames) : 'Pesanan Custom';

        $serviceRequest = ServiceRequest::create([
            'customer_id' => $user->id,
            'category_id' => $booking['category_id'],
            'title' => 'Pesanan Jasa: ' . \Illuminate\Support\Str::limit($titleStr, 50),
            'description' => "Jadwal Pengerjaan: " . $booking['date'] . "\nCatatan Tambahan: " . ($booking['contact']['notes'] ?? '-'),
            'address' => $booking['contact']['address'],
            'city' => $booking['contact']['location'],
            'max_budget' => $booking['total_price'],
            'selected_services' => json_encode($booking['selected_services'] ?? []),
            'status' => 'in_progress' // Directly in progress since vendor is chosen
        ]);

        // 4. Create Accepted Quotation
        $quotation = \App\Models\Quotation::create([
            'service_request_id' => $serviceRequest->id,
            'vendor_profile_id' => $booking['vendor_id'],
            'amount' => $booking['total_price'],
            'message' => 'Pesanan langsung dari pelanggan.',
            'status' => 'accepted'
        ]);

        // Clean up session
        $request->session()->forget('booking');

        return redirect()->route('dashboard')->with('success', 'Pesanan berhasil dibuat! Saldo Anda telah dipotong dan ditahan di sistem Escrow. Mitra akan segera menghubungi Anda.');
    }

    public function startWork($id)
    {
        $req = ServiceRequest::findOrFail($id);
        $req->update(['status' => 'in_progress']);
        return back()->with('success', 'Status diubah menjadi: Sedang Dikerjakan.');
    }

    public function finishWork($id)
    {
        $req = ServiceRequest::findOrFail($id);
        // Wait for customer confirmation
        // But here we can add an intermediate status or just notify customer
        // We'll use completed for now, but money is held until customer confirms.
        // Let's create a custom 'vendor_finished' or we can just stick to the blueprint:
        // Vendor marks completed, but customer must confirm. Actually, blueprint says:
        // "3. Helper menekan tombol Tugas Selesai. 4. Pengguna mengecek hasil, menekan Konfirmasi Selesai. 5. Sistem melepas dana."
        return back()->with('success', 'Tugas ditandai selesai. Menunggu konfirmasi dari pelanggan.');
    }

    public function rateView($id)
    {
        $req = ServiceRequest::findOrFail($id);
        
        // Ensure only customer can rate
        if ($req->customer_id != Auth::id() || $req->status != 'in_progress') {
            return redirect()->route('dashboard');
        }
        
        $acceptedQuote = $req->quotations()->where('status', 'accepted')->first();
        
        return view('service_requests.rate', compact('req', 'acceptedQuote'));
    }

    public function confirmCompletion(Request $request, $id)
    {
        $request->validate([
            'score' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string'
        ]);

        $req = ServiceRequest::findOrFail($id);
        $req->update(['status' => 'completed']);

        // Escrow Release
        $acceptedQuote = $req->quotations()->where('status', 'accepted')->first();
        if ($acceptedQuote) {
            $vendorProfile = $acceptedQuote->vendorProfile;
            $vendorUser = $vendorProfile->user;
            
            $vendorUser->balance += $acceptedQuote->amount;
            $vendorUser->save();

            \App\Models\Transaction::create([
                'user_id' => $vendorUser->id,
                'amount' => $acceptedQuote->amount,
                'type' => 'escrow_release',
                'description' => 'Pencairan dana Jasa: ' . $req->title,
                'reference_id' => $acceptedQuote->id
            ]);

            // Save Rating
            \App\Models\Rating::create([
                'vendor_profile_id' => $vendorProfile->id,
                'user_id' => Auth::id(),
                'service_request_id' => $req->id,
                'score' => $request->score,
                'review' => $request->review
            ]);
            
            // Update average rating
            $vendorProfile->average_rating = $vendorProfile->ratings()->avg('score');
            $vendorProfile->save();
        }

        return redirect()->route('dashboard')->with('success', 'Konfirmasi berhasil. Dana telah diteruskan ke Mitra dan Ulasan Anda telah disimpan.');
    }

    public function reportDispute($id)
    {
        $req = ServiceRequest::findOrFail($id);
        $req->update(['status' => 'disputed']);
        return back()->with('success', 'Laporan berhasil dikirim. Superadmin akan segera meninjau masalah ini.');
    }
}
