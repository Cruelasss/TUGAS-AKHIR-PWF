<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Vendor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if (session('success'))
                <div class="p-4 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-200">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-red-50 text-red-700 rounded-xl border border-red-200">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl">
                <div class="p-6 border-b border-gray-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Cari Pekerjaan Tersedia</h3>
                    <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold">{{ $requests->count() }} Job Baru</span>
                </div>
                
                <div class="p-6 divide-y divide-gray-100">
                    @forelse ($requests as $req)
                        <div class="py-6 flex flex-col md:flex-row gap-6 items-start">
                            <div class="flex-1">
                                <h4 class="text-xl font-bold text-gray-900 mb-1">{{ $req->title }}</h4>
                                <p class="text-sm text-gray-500 mb-3"><i class="fas fa-map-marker-alt mr-1"></i>{{ $req->address }}, {{ $req->city }}</p>
                                <p class="text-gray-700 mb-4 bg-gray-50 p-4 rounded-xl border border-gray-100">{{ $req->description }}</p>
                            </div>
                            
                            <div class="w-full md:w-1/3 bg-white border-2 border-indigo-50 rounded-xl p-5 shadow-sm">
                                <h5 class="font-bold text-indigo-900 mb-3 border-b border-indigo-50 pb-2">Kirim Penawaran Harga</h5>
                                <form action="{{ route('quotations.store', $req->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="block text-xs font-semibold text-gray-600 mb-1">Estimasi Harga (Rp)</label>
                                        <input type="number" name="amount" class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" placeholder="150000" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan Tambahan</label>
                                        <textarea name="message" rows="2" class="w-full text-sm rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 resize-none" placeholder="Termasuk biaya sparepart..."></textarea>
                                    </div>
                                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm">
                                        Kirim Penawaran
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <p>Belum ada permintaan jasa baru dari pelanggan saat ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
