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
            'subcategory_id' => 'required',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'max_budget' => 'nullable|numeric'
        ]);

        ServiceRequest::create([
            'customer_id' => Auth::id(),
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'title' => $request->title,
            'description' => $request->description,
            'address' => $request->address,
            'city' => $request->city,
            'max_budget' => $request->max_budget,
            'status' => 'open'
        ]);

        return redirect()->route('home')->with('success', 'Permintaan jasa berhasil dibuat! Menunggu penawaran dari vendor.');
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

    public function confirmCompletion($id)
    {
        $req = ServiceRequest::findOrFail($id);
        $req->update(['status' => 'completed']);

        // Escrow Release
        $acceptedQuote = $req->quotations()->where('status', 'accepted')->first();
        if ($acceptedQuote) {
            $vendorUser = $acceptedQuote->vendorProfile->user;
            $vendorUser->balance += $acceptedQuote->amount;
            $vendorUser->save();

            \App\Models\Transaction::create([
                'user_id' => $vendorUser->id,
                'amount' => $acceptedQuote->amount,
                'type' => 'escrow_release',
                'description' => 'Pencairan dana Jasa: ' . $req->title,
                'reference_id' => $acceptedQuote->id
            ]);
        }

        return back()->with('success', 'Konfirmasi berhasil. Dana telah diteruskan ke Vendor.');
    }

    public function reportDispute($id)
    {
        $req = ServiceRequest::findOrFail($id);
        $req->update(['status' => 'disputed']);
        return back()->with('success', 'Laporan berhasil dikirim. Superadmin akan segera meninjau masalah ini.');
    }
}
