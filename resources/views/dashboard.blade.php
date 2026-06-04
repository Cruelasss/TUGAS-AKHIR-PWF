<x-app-layout>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Outfit', sans-serif; background-color: #F8FAFC; }
    </style>
    
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-10">
        <!-- Top Title -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard Anda</h1>
                <p class="text-slate-500 font-medium mt-1">Kelola saldo, pesanan, dan profil di satu tempat.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-2xl bg-emerald-50 p-4 border border-emerald-100 flex items-start gap-3 shadow-sm animate-[slideDown_0.5s_ease-out]">
                <div class="bg-emerald-500 text-white rounded-full p-1 mt-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-emerald-800">Berhasil!</h3>
                    <p class="text-sm text-emerald-600 mt-0.5">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-2xl bg-red-50 p-4 border border-red-100 flex items-start gap-3 shadow-sm animate-[slideDown_0.5s_ease-out]">
                <div class="bg-red-500 text-white rounded-full p-1 mt-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-red-800">Gagal!</h3>
                    <p class="text-sm text-red-600 mt-0.5">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column: Wallet & Quick Actions -->
            <div class="lg:col-span-1 space-y-8">
                <!-- Wallet Card (Premium Look) -->
                <div class="relative overflow-hidden rounded-[2rem] shadow-xl shadow-indigo-500/20 bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-800 text-white transform hover:-translate-y-1 transition-transform duration-300">
                    <!-- Decor -->
                    <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10 blur-2xl"></div>
                    <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-32 h-32 rounded-full bg-pink-400 opacity-20 blur-2xl"></div>
                    
                    <div class="p-8 relative z-10">
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-indigo-100 font-semibold text-sm tracking-widest uppercase">Saldo Virtual</span>
                            <svg class="w-6 h-6 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                        
                        <div class="mb-8">
                            <span class="text-lg font-bold text-indigo-200 align-top">Rp</span>
                            <span class="text-5xl font-extrabold tracking-tight">{{ number_format(Auth::user()->balance, 0, ',', '.') }}</span>
                        </div>

                        <form action="{{ route('wallet.topup') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center gap-2 bg-white/20 hover:bg-white/30 backdrop-blur-md text-white border border-white/30 rounded-xl py-3 font-bold transition-all duration-300 group">
                                <svg class="w-5 h-5 group-hover:scale-125 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Top Up (Dummy Rp 1 Jt)
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-slate-100">
                    <h3 class="font-bold text-slate-800 mb-4">Aksi Cepat</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('requests.create') }}" class="flex flex-col items-center justify-center p-4 rounded-2xl bg-slate-50 hover:bg-indigo-50 border border-slate-100 hover:border-indigo-100 text-slate-600 hover:text-indigo-600 transition-colors group">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mb-2 shadow-sm group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <span class="text-xs font-bold text-center">Buat Request</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex flex-col items-center justify-center p-4 rounded-2xl bg-slate-50 hover:bg-indigo-50 border border-slate-100 hover:border-indigo-100 text-slate-600 hover:text-indigo-600 transition-colors group">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mb-2 shadow-sm group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <span class="text-xs font-bold text-center">Pengaturan</span>
                        </a>
                    </div>
                </div>

                <!-- Mitra Promo Banner -->
                @if(Auth::user()->role === 'customer')
                <div class="bg-gradient-to-br from-[#de2169] to-[#c21958] rounded-[2rem] p-6 shadow-lg shadow-pink-500/20 text-white relative overflow-hidden group">
                    <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 rounded-full bg-white opacity-10 blur-xl group-hover:scale-150 transition-transform duration-700"></div>
                    <h3 class="font-bold text-lg mb-2 relative z-10">Ingin Penghasilan Tambahan?</h3>
                    <p class="text-pink-100 text-sm mb-4 relative z-10">Bergabunglah sebagai Mitra Vendor kami dan mulai hasilkan uang sesuai keahlian Anda!</p>
                    <a href="{{ route('vendor.register') }}" class="inline-block w-full text-center bg-white text-[#de2169] font-bold text-sm py-2.5 rounded-xl hover:bg-pink-50 transition-colors shadow-sm relative z-10">
                        Daftar Menjadi Mitra
                    </a>
                </div>
                @endif
            </div>

            <!-- Right Column: Requests List -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden h-full">
                    <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="text-xl font-bold text-slate-800">Permintaan Jasa Anda</h3>
                    </div>
                    
                    @if($requests->isEmpty())
                        <div class="p-12 text-center flex flex-col items-center justify-center min-h-[400px]">
                            <div class="w-32 h-32 bg-indigo-50 rounded-full flex items-center justify-center mb-6">
                                <svg class="w-16 h-16 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h4 class="text-xl font-bold text-slate-800 mb-2">Belum Ada Permintaan</h4>
                            <p class="text-slate-500 font-medium mb-8 max-w-sm">Tuliskan kebutuhan Anda, dan vendor profesional kami akan segera memberikan penawaran harga terbaik.</p>
                            
                            <a href="{{ route('requests.create') }}" class="px-8 py-3.5 bg-slate-900 text-white text-sm font-bold rounded-full hover:bg-indigo-600 shadow-lg hover:shadow-indigo-500/30 transition-all duration-300 hover:-translate-y-1">
                                Buat Permintaan Sekarang
                            </a>
                        </div>
                    @else
                        <div class="divide-y divide-slate-100">
                            @foreach($requests as $req)
                                <div class="p-6 hover:bg-slate-50 transition-colors">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="text-lg font-bold text-slate-800">{{ $req->title }}</h4>
                                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                            @if($req->status == 'open') bg-blue-100 text-blue-700
                                            @elseif($req->status == 'taken') bg-amber-100 text-amber-700
                                            @elseif($req->status == 'completed') bg-emerald-100 text-emerald-700
                                            @else bg-slate-100 text-slate-700 @endif
                                        ">
                                            {{ $req->status }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-slate-600 mb-4">{{ Str::limit($req->description, 100) }}</p>
                                    <div class="flex items-center gap-4 text-xs font-semibold text-slate-500 mb-4">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            {{ $req->city }}
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            {{ $req->created_at->diffForHumans() }}
                                        </div>
                                    </div>

                                    @if($req->quotations->count() > 0)
                                        <div class="mt-4 bg-indigo-50/50 rounded-xl p-4 border border-indigo-100">
                                            <h5 class="text-sm font-bold text-indigo-900 mb-3 border-b border-indigo-100 pb-2">Penawaran Masuk ({{ $req->quotations->count() }})</h5>
                                            <div class="space-y-3">
                                                @foreach($req->quotations as $quote)
                                                    <div class="flex flex-col sm:flex-row justify-between sm:items-center bg-white p-3 rounded-lg shadow-sm border border-slate-100 gap-3">
                                                        <div>
                                                            <div class="font-bold text-slate-800 flex items-center gap-2">
                                                                Rp {{ number_format($quote->amount, 0, ',', '.') }}
                                                                @if($quote->status == 'accepted')
                                                                    <span class="bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded text-[10px] uppercase">Diterima</span>
                                                                @endif
                                                            </div>
                                                            <p class="text-xs text-slate-500 mt-1">Vendor ID: {{ $quote->vendor_profile_id }} &bull; "{{ $quote->message }}"</p>
                                                        </div>
                                                        @if($req->status == 'open' && $quote->status == 'pending')
                                                            <form action="{{ route('quotations.accept', $quote->id) }}" method="POST">
                                                                @csrf
                                                                <button class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2 rounded-lg shadow-sm transition-colors">
                                                                    Terima & Bayar
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
