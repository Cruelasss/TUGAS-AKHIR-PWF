<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quotation;
use Illuminate\Support\Facades\Auth;

class QuotationController extends Controller
{
    public function store(Request $request, $service_request_id)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'message' => 'nullable|string'
        ]);

        $vendorProfile = Auth::user()->vendorProfile;
        if(!$vendorProfile || $vendorProfile->status !== 'approved') {
            return back()->with('error', 'Silakan daftar dan tunggu verifikasi profil vendor Anda terlebih dahulu.');
        }

        $serviceRequest = \App\Models\ServiceRequest::findOrFail($service_request_id);

        if ($serviceRequest->status !== 'open') {
            return back()->with('error', 'Permintaan jasa ini sudah ditutup untuk penawaran baru.');
        }

        if ($serviceRequest->quotations()->count() >= 5) {
            return back()->with('error', 'Kuota penawaran (maksimal 5) sudah penuh.');
        }

        // Prevent duplicate bid from same vendor
        if ($serviceRequest->quotations()->where('vendor_profile_id', $vendorProfile->id)->exists()) {
            return back()->with('error', 'Anda sudah memberikan penawaran untuk permintaan ini.');
        }

        Quotation::create([
            'service_request_id' => $service_request_id,
            'vendor_profile_id' => $vendorProfile->id,
            'amount' => $request->amount,
            'message' => $request->message,
            'status' => 'pending'
        ]);

        // If this was the 5th bid, close it
        if ($serviceRequest->quotations()->count() >= 5) {
            $serviceRequest->update(['status' => 'bidding_closed']);
        }

        return back()->with('success', 'Penawaran harga berhasil dikirimkan ke Pelanggan!');
    }

    public function accept(Request $request, $id)
    {
        $quotation = Quotation::findOrFail($id);
        $customer = Auth::user();

        if ($customer->balance < $quotation->amount) {
            return back()->with('error', 'Saldo Virtual Anda tidak mencukupi. Silakan Top Up terlebih dahulu.');
        }

        // Potong Saldo
        $customer->balance -= $quotation->amount;
        $customer->save();

        // Update Status
        $quotation->update(['status' => 'accepted']);
        $quotation->serviceRequest->update(['status' => 'assigned']);

        // Catat Transaksi Escrow Hold
        \App\Models\Transaction::create([
            'user_id' => $customer->id,
            'amount' => $quotation->amount,
            'type' => 'escrow_hold',
            'description' => 'Dana ditahan (Escrow) untuk Jasa: ' . $quotation->serviceRequest->title,
            'reference_id' => $quotation->id
        ]);

        return back()->with('success', 'Pembayaran Berhasil! Uang ditahan di sistem. Vendor akan segera menghubungi Anda.');
    }
}
