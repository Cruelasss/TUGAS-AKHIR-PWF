<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bantu-Apa-Aja | Temukan Jasa Terbaik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #F8FAFC; }
        .glass-nav { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border-bottom: 1px solid rgba(255,255,255,0.4); }
        .blob { animation: blob 8s infinite alternate cubic-bezier(0.4, 0, 0.2, 1); }
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; }
            50% { transform: translate(30px, -50px) scale(1.1); border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
            100% { transform: translate(-20px, 20px) scale(0.9); border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; }
        }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.5); }
    </style>
</head>
<body class="antialiased text-slate-800 overflow-x-hidden relative">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-8">
                    <a href="/" class="flex items-center gap-3 group">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-xl shadow-lg shadow-purple-500/30 flex items-center justify-center transform group-hover:rotate-12 transition-all duration-300">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="font-extrabold text-2xl tracking-tight text-slate-900">Bantu<span class="text-indigo-600">ApaAja</span></span>
                    </a>
                    
                    <div class="hidden lg:block">
                        <div class="relative flex items-center w-80 h-11 rounded-full bg-slate-100/80 hover:bg-white focus-within:bg-white focus-within:ring-2 focus-within:ring-indigo-500/50 focus-within:shadow-lg transition-all duration-300 px-4">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input class="w-full bg-transparent outline-none text-sm text-slate-700 px-3 placeholder-slate-400 font-medium" type="text" placeholder="Cari Jasa (mis. Service AC)..." />
                        </div>
                    </div>
                </div>

                <div class="flex items-center space-x-6">
                    <a href="{{ route('vendor.register') }}" class="hidden md:inline-flex items-center px-6 py-2.5 rounded-full text-sm font-semibold text-slate-700 bg-white border border-slate-200 hover:border-indigo-300 hover:text-indigo-600 hover:shadow-md transition-all duration-300">
                        Jadi Mitra Vendor
                    </a>
                    
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-3 px-2 py-1 rounded-full hover:bg-slate-100 transition-colors">
                                <span class="text-sm font-bold text-slate-700">{{ Auth::user()->name }}</span>
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4F46E5&color=fff&rounded=true" class="w-9 h-9 rounded-full shadow-sm">
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-2.5 text-sm font-bold text-white bg-slate-900 rounded-full hover:bg-indigo-600 shadow-lg hover:shadow-indigo-500/30 transition-all duration-300 hover:-translate-y-0.5">
                                Masuk / Daftar
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative min-h-[90vh] flex items-center justify-center pt-20 overflow-hidden">
        <!-- Animated Background Blobs -->
        <div class="absolute top-0 -left-4 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-50 blob"></div>
        <div class="absolute top-0 -right-4 w-96 h-96 bg-yellow-300 rounded-full mix-blend-multiply filter blur-3xl opacity-50 blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-50 blob animation-delay-4000"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-8 items-center">
                
                <div class="text-center lg:text-left space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-sm font-bold mb-4 shadow-sm animate-bounce">
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                        </span>
                        Platform Jasa #1 di Indonesia
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-extrabold text-slate-900 leading-[1.1] tracking-tight">
                        Pesan Jasa <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500">
                            Terbaik & Terpercaya
                        </span>
                    </h1>
                    <p class="text-lg text-slate-600 font-medium max-w-xl mx-auto lg:mx-0 leading-relaxed">
                        Mulai dari renovasi rumah, service elektronik, hingga kebersihan. Temukan tukang profesional dalam hitungan menit dengan garansi uang kembali.
                    </p>
                    
                    <form action="{{ url('/jasa/search') }}" method="GET" class="mt-8 bg-white p-3 rounded-2xl shadow-xl border border-slate-200 flex flex-col sm:flex-row gap-3 relative z-20">
                        <div class="flex-1 border-b sm:border-b-0 sm:border-r border-slate-200 pr-0 sm:pr-3 relative">
                            <label class="block text-[10px] font-bold text-[#de2169] uppercase tracking-wider mb-1 pl-1 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                Jasa
                            </label>
                            <select name="category" class="w-full border-none focus:ring-0 text-slate-700 font-bold bg-transparent text-sm cursor-pointer outline-none pb-2 sm:pb-0" required>
                                <option value="">Pilih Jasa...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex-1 pr-0 sm:pr-3 relative">
                            <label class="block text-[10px] font-bold text-[#de2169] uppercase tracking-wider mb-1 pl-1 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Lokasi
                            </label>
                            <select name="location" class="w-full border-none focus:ring-0 text-slate-700 font-bold bg-transparent text-sm cursor-pointer outline-none">
                                <option value="">Semua Lokasi</option>
                                @foreach($locations as $prov)
                                    <option value="{{ $prov->name }}">{{ $prov->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="bg-[#de2169] hover:bg-[#c21958] text-white font-bold px-8 py-3 rounded-xl transition-colors whitespace-nowrap shadow-md">
                            Temukan Jasa
                        </button>
                    </form>

                    <div class="pt-8 flex items-center justify-center lg:justify-start gap-4 text-sm font-medium text-slate-500">
                        <div class="flex -space-x-2">
                            <img class="w-8 h-8 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=1" alt="User">
                            <img class="w-8 h-8 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=2" alt="User">
                            <img class="w-8 h-8 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=3" alt="User">
                            <div class="w-8 h-8 rounded-full border-2 border-white bg-slate-100 flex items-center justify-center text-xs font-bold text-slate-600">+10k</div>
                        </div>
                        <span>Pengguna percaya pada kami</span>
                    </div>
                </div>

                <div class="relative hidden lg:block">
                    <!-- Glassmorphism Card Floating -->
                    <div class="absolute top-10 -left-10 z-20 glass-card p-4 rounded-2xl shadow-2xl animate-[bounce_4s_infinite]">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">AC Beres!</p>
                                <p class="text-xs font-medium text-slate-500">Tukang tiba dalam 30 menit</p>
                            </div>
                        </div>
                    </div>

                    <img src="https://images.unsplash.com/photo-1621905251189-08b45d6a269e?q=80&w=2069&auto=format&fit=crop" class="rounded-[2.5rem] shadow-2xl w-full object-cover h-[600px] transform hover:scale-[1.02] transition-transform duration-500">
                    
                    <!-- Decorative Elements -->
                    <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-[url('https://www.transparenttextures.com/patterns/dots-3.png')] opacity-20"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Section -->
    <div class="bg-white py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">Layanan Terpopuler</h2>
                <p class="text-slate-500 font-medium">Pilih kategori jasa yang Anda butuhkan hari ini.</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Cat 1 -->
                <a href="#" class="group relative overflow-hidden rounded-3xl aspect-square flex flex-col items-center justify-center p-6 border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-indigo-500/20 hover:-translate-y-2 transition-all duration-300 bg-gradient-to-b from-white to-slate-50">
                    <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-800">Service AC</h3>
                </a>
                
                <!-- Cat 2 -->
                <a href="#" class="group relative overflow-hidden rounded-3xl aspect-square flex flex-col items-center justify-center p-6 border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-orange-500/20 hover:-translate-y-2 transition-all duration-300 bg-gradient-to-b from-white to-slate-50">
                    <div class="w-20 h-20 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-orange-500 group-hover:text-white transition-all duration-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-800">Renovasi</h3>
                </a>

                <!-- Cat 3 -->
                <a href="#" class="group relative overflow-hidden rounded-3xl aspect-square flex flex-col items-center justify-center p-6 border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-emerald-500/20 hover:-translate-y-2 transition-all duration-300 bg-gradient-to-b from-white to-slate-50">
                    <div class="w-20 h-20 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-emerald-500 group-hover:text-white transition-all duration-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-800">Kebersihan</h3>
                </a>

                <!-- Cat 4 -->
                <a href="#" class="group relative overflow-hidden rounded-3xl aspect-square flex flex-col items-center justify-center p-6 border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-pink-500/20 hover:-translate-y-2 transition-all duration-300 bg-gradient-to-b from-white to-slate-50">
                    <div class="w-20 h-20 bg-pink-50 text-pink-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-pink-500 group-hover:text-white transition-all duration-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-800">Lainnya</h3>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
