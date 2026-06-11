<x-app-layout>
    <div class="bg-slate-50 min-h-screen py-10 pb-24">
        <div class="max-w-3xl mx-auto px-4">
            
            <div class="mb-8">
                <a href="javascript:history.back()" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-[#de2169] transition-colors mb-4">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Kembali
                </a>
                <h1 class="text-2xl font-extrabold text-slate-900">Detail Kontak</h1>
                <p class="text-slate-500 text-sm mt-1">Mitra Sejasa akan menghubungi Anda melalui WhatsApp.</p>
            </div>

            <form action="{{ route('checkout.process') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-6">
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1">Masukkan nama Anda <span class="text-[#de2169]">*</span></label>
                        <input type="text" name="name" class="w-full border border-slate-300 focus:ring-[#de2169] focus:border-[#de2169] rounded-xl p-3 text-sm text-slate-700" placeholder="Nama Lengkap" required value="{{ Auth::check() ? Auth::user()->name : '' }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1">Masukkan email Anda <span class="text-[#de2169]">*</span></label>
                        <input type="email" name="email" class="w-full border border-slate-300 focus:ring-[#de2169] focus:border-[#de2169] rounded-xl p-3 text-sm text-slate-700" placeholder="Alamat Email" required value="{{ Auth::check() ? Auth::user()->email : '' }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1">Masukkan nomor WhatsApp <span class="text-[#de2169]">*</span></label>
                        <input type="text" name="whatsapp" class="w-full border border-slate-300 focus:ring-[#de2169] focus:border-[#de2169] rounded-xl p-3 text-sm text-slate-700" placeholder="Contoh: 08123456789" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1">Catatan</label>
                        <textarea name="notes" rows="3" class="w-full border border-slate-300 focus:ring-[#de2169] focus:border-[#de2169] rounded-xl p-3 text-sm text-slate-700" placeholder="Tambah catatan untuk penyedia jasa (opsional)"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1">Lokasi Daerah <span class="text-[#de2169]">*</span></label>
                        <input type="text" name="location" class="w-full border border-slate-300 focus:ring-[#de2169] focus:border-[#de2169] rounded-xl p-3 text-sm text-slate-700" placeholder="Kecamatan, Kota" required value="{{ $booking['location'] ?? '' }}">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-1">Alamat Lengkap <span class="text-[#de2169]">*</span></label>
                        <textarea name="address" rows="3" class="w-full border border-slate-300 focus:ring-[#de2169] focus:border-[#de2169] rounded-xl p-3 text-sm text-slate-700" placeholder="Masukkan alamat lengkap Anda (Jalan, RT/RW, Patokan)" required></textarea>
                    </div>

                </div>

                <!-- Order Summary Panel -->
                <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-5 mt-6">
                    <h3 class="font-bold text-indigo-900 mb-3 text-sm uppercase tracking-wider">Ringkasan Pesanan</h3>
                    <div class="mb-4 border-b border-indigo-100 pb-4">
                        @if(!empty($booking['selected_services']))
                            @foreach($booking['selected_services'] as $service)
                            <div class="flex justify-between items-start text-sm text-indigo-800 mb-2">
                                <div class="flex-1 pr-4">
                                    <span class="font-semibold">{{ $service['name'] }}</span>
                                    @if(isset($service['description']) && $service['description'])
                                        <p class="text-xs text-indigo-500 mt-0.5">{{ $service['description'] }}</p>
                                    @endif
                                </div>
                                <span class="font-bold shrink-0">Rp {{ number_format($service['price'], 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                        @else
                            <div class="text-sm text-indigo-800 mb-2">Tidak ada layanan spesifik dipilih.</div>
                        @endif
                    </div>
                    
                    <div class="flex justify-between items-center text-sm text-indigo-900 mb-2 font-bold text-lg">
                        <span>Total Tagihan</span>
                        <span>Rp {{ number_format($booking['total_price'] ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm text-indigo-800 mb-2 mt-4">
                        <span>Jadwal Pengerjaan</span>
                        <span class="font-bold">{{ $booking['date'] ?? date('Y-m-d') }}</span>
                    </div>
                    
                    @if(!Auth::check())
                    <div class="mt-4 bg-white/60 p-3 rounded-xl border border-indigo-200">
                        <div class="flex gap-3">
                            <svg class="w-6 h-6 text-indigo-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            <p class="text-xs text-indigo-800 font-medium leading-relaxed">
                                Pembayaran menggunakan <strong>Saldo Escrow</strong>. Anda akan diminta untuk masuk/mendaftar pada langkah selanjutnya untuk keamanan transaksi.
                            </p>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-[#de2169] hover:bg-[#c21958] text-white font-bold text-lg py-4 rounded-xl transition-colors shadow-xl shadow-pink-500/30">
                        {{ Auth::check() ? 'Buat Permintaan & Bayar' : 'Lanjut ke Pembayaran' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
