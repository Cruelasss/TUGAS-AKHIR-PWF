<x-app-layout>
    <div class="bg-slate-50 min-h-screen pb-24">
        <!-- Header -->
        <div class="bg-[#de2169] pt-12 pb-24 mb-8 text-white relative">
            <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
                <h1 class="text-3xl font-extrabold mb-2">Mitra {{ $category->name }}</h1>
                <p class="text-pink-100">Menampilkan penyedia jasa di {{ $location ? 'di ' . $location : '' }}</p>
            </div>
            <!-- Curve -->
            <svg class="absolute bottom-0 w-full h-12 text-slate-50 fill-current" preserveAspectRatio="none" viewBox="0 0 1440 320"><path d="M0,128L48,138.7C96,149,192,171,288,170.7C384,171,480,149,576,144C672,139,768,149,864,165.3C960,181,1056,203,1152,192C1248,181,1344,139,1392,117.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>
        </div>

        <div class="max-w-4xl mx-auto px-4 -mt-20 relative z-20">
            @forelse ($vendors as $vendor)
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 mb-6 p-6 flex flex-col md:flex-row gap-6 items-center hover:shadow-md transition-shadow">
                    <div class="w-24 h-24 bg-pink-50 rounded-full flex-shrink-0 flex items-center justify-center text-[#de2169] text-3xl font-bold">
                        {{ substr($vendor->business_name, 0, 1) }}
                    </div>
                    <div class="flex-1 text-center md:text-left">
                        <h2 class="text-xl font-bold text-slate-800">{{ $vendor->business_name }}</h2>
                        <div class="flex items-center justify-center md:justify-start text-yellow-400 gap-1 my-1">
                            <i class="fas fa-star text-sm"></i>
                            <span class="text-slate-500 font-medium text-xs ml-1">{{ $vendor->average_rating > 0 ? number_format($vendor->average_rating, 1) : 'Baru' }} ({{ $vendor->ratings()->count() }} ulasan)</span>
                        </div>
                        <p class="text-sm text-slate-500 mb-2"><i class="fas fa-map-marker-alt mr-1"></i> {{ $vendor->city_name }}, {{ $vendor->province_name }}</p>
                        <p class="text-slate-600 text-sm line-clamp-2">{{ $vendor->description }}</p>
                    </div>
                    <div class="w-full md:w-auto flex-shrink-0">
                        <a href="{{ route('vendor.show', $vendor->id) }}" class="block w-full text-center bg-[#de2169] hover:bg-[#c21958] text-white font-bold px-6 py-3 rounded-xl transition-colors shadow-sm">
                            Lihat Layanan
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-12 text-center">
                    <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400">
                        <i class="fas fa-search text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-2">Belum ada Mitra</h3>
                    <p class="text-slate-500 text-sm">Maaf, belum ada mitra yang tersedia untuk kategori dan lokasi ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
