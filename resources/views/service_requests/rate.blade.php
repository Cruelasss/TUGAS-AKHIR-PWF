<x-app-layout>
    <div class="bg-slate-50 min-h-screen py-10 pb-24">
        <div class="max-w-2xl mx-auto px-4">
            
            <div class="mb-8 text-center">
                <h1 class="text-3xl font-extrabold text-slate-900">Selesaikan Pesanan & Beri Ulasan</h1>
                <p class="text-slate-500 mt-2">Pekerjaan telah selesai. Bagaimana pendapat Anda tentang layanan dari Mitra kami?</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-pink-50 rounded-full flex items-center justify-center text-[#de2169] text-2xl font-bold mx-auto mb-3">
                        {{ substr($acceptedQuote->vendorProfile->business_name ?? 'M', 0, 1) }}
                    </div>
                    <h2 class="text-xl font-bold text-slate-800">{{ $acceptedQuote->vendorProfile->business_name ?? 'Mitra Vendor' }}</h2>
                    <p class="text-sm text-slate-500">{{ $req->title }}</p>
                </div>

                <form action="{{ route('requests.confirm', $req->id) }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="text-center">
                        <label class="block text-sm font-bold text-slate-800 mb-4">Berikan Penilaian Bintang</label>
                        <div class="flex justify-center gap-2 flex-row-reverse group">
                            <!-- Star Rating (using CSS peer hack for hover/checked states) -->
                            @for($i = 5; $i >= 1; $i--)
                            <input type="radio" name="score" id="star{{ $i }}" value="{{ $i }}" class="peer hidden" {{ $i==5 ? 'checked' : '' }} required>
                            <label for="star{{ $i }}" class="cursor-pointer text-slate-300 peer-checked:text-yellow-400 hover:text-yellow-400 peer-hover:text-yellow-400 transition-colors">
                                <i class="fas fa-star text-4xl"></i>
                            </label>
                            @endfor
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-800 mb-2">Tulis Ulasan (Opsional)</label>
                        <textarea name="review" rows="4" class="w-full border border-slate-300 focus:ring-[#de2169] focus:border-[#de2169] rounded-xl p-4 text-sm text-slate-700 resize-none shadow-sm" placeholder="Ceritakan pengalaman Anda menggunakan jasa mitra ini..."></textarea>
                    </div>

                    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 flex gap-3 items-start">
                        <i class="fas fa-info-circle text-indigo-500 mt-0.5"></i>
                        <p class="text-xs text-indigo-800 leading-relaxed">
                            Dengan menekan tombol di bawah, Anda mengkonfirmasi bahwa pekerjaan telah selesai dan dana yang tertahan di Escrow akan segera diteruskan ke Mitra.
                        </p>
                    </div>

                    <button type="submit" class="w-full bg-[#de2169] hover:bg-[#c21958] text-white font-bold text-lg py-4 rounded-xl transition-colors shadow-xl shadow-pink-500/30">
                        Kirim Ulasan & Selesaikan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Add fontawesome for stars if not available globally -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* CSS to make hovering over stars fill previous stars */
        .group:hover label {
            color: #cbd5e1; /* reset to slate-300 */
        }
        .group label:hover,
        .group label:hover ~ label,
        .group input:checked ~ label,
        .group input:checked:hover ~ label {
            color: #facc15; /* yellow-400 */
        }
    </style>
</x-app-layout>
