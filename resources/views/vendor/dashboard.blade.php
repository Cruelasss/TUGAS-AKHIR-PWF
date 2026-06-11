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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl mb-8">
                <div class="p-6 border-b border-gray-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Layanan Saya & Daftar Harga</h3>
                    <button onclick="document.getElementById('add-service-form').classList.toggle('hidden')" class="bg-[#de2169] hover:bg-[#c21958] text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm transition-colors">+ Tambah Layanan</button>
                </div>
                
                <div id="add-service-form" class="hidden p-6 bg-gray-50 border-b border-gray-200">
                    <form action="{{ route('vendor.services.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Nama Jasa (Contoh: Cuci AC Split)</label>
                                <input type="text" name="name" class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Harga (Rp)</label>
                                <input type="number" name="price" class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi Tambahan (Opsional)</label>
                                <textarea name="description" rows="2" class="w-full border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-bold shadow-sm">Simpan Jasa</button>
                        </div>
                    </form>
                </div>

                <div class="p-6">
                    @if($services->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach($services as $service)
                                <div class="border border-gray-200 rounded-xl p-5 hover:border-[#46A7B3] transition-colors relative group">
                                    <h4 class="font-bold text-gray-800 text-lg mb-1">{{ $service->name }}</h4>
                                    <p class="text-sm text-gray-500 mb-3 line-clamp-2 h-10">{{ $service->description }}</p>
                                    <p class="font-bold text-[#de2169] text-lg">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                                    
                                    <form action="{{ route('vendor.services.destroy', $service->id) }}" method="POST" class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Hapus jasa ini?')" class="w-8 h-8 bg-red-100 text-red-600 rounded-full flex items-center justify-center hover:bg-red-200 transition-colors">
                                            <i class="fas fa-trash text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-box-open text-gray-400 text-2xl"></i>
                            </div>
                            <p class="text-gray-500 font-medium">Belum ada layanan yang ditambahkan.<br>Silakan tambah layanan dan harga agar pelanggan dapat memesan jasa Anda.</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl">
                <div class="p-6 border-b border-gray-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Pesanan Aktif (Dari Pelanggan)</h3>
                    <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold">{{ $activeJobs->count() }} Pesanan</span>
                </div>
                
                <div class="p-6 divide-y divide-gray-100">
                    @forelse ($activeJobs as $job)
                        <div class="py-6 flex flex-col md:flex-row gap-6 items-start">
                            <div class="flex-1">
                                <div class="flex justify-between">
                                    <h4 class="text-xl font-bold text-gray-900 mb-1">{{ $job->title }}</h4>
                                    <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded font-bold">{{ strtoupper($job->status) }}</span>
                                </div>
                                <p class="text-sm text-gray-500 mb-3"><i class="fas fa-map-marker-alt mr-1"></i>{{ $job->address }}, {{ $job->city }}</p>
                                <p class="text-gray-700 mb-4 bg-gray-50 p-4 rounded-xl border border-gray-100">{{ $job->description }}</p>
                                <div class="text-sm font-bold text-gray-800 bg-indigo-50 p-3 rounded-lg border border-indigo-100 mb-4">
                                    Nilai Pesanan: Rp {{ number_format($job->budget, 0, ',', '.') }}
                                </div>
                            </div>
                            
                            <div class="w-full md:w-1/3 bg-white border-2 border-indigo-50 rounded-xl p-5 shadow-sm text-center flex flex-col justify-center items-center gap-3">
                                <h5 class="font-bold text-slate-800">Hubungi Pelanggan</h5>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $job->customer->vendorProfile->phone_number ?? $job->customer->phone ?? '628123456789') }}?text=Halo%20{{ urlencode($job->customer->name) }},%20saya%20dari%20Bantu%20Apa%20Aja%20terkait%20pesanan%20jasa%20Anda." target="_blank" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-3 px-4 rounded-lg transition-colors flex items-center justify-center gap-2">
                                    <i class="fab fa-whatsapp text-lg"></i> WhatsApp Pelanggan
                                </a>
                                @if($job->status === 'open' || $job->status === 'in_progress')
                                <form action="{{ route('requests.finish', $job->id) }}" method="POST" class="w-full">
                                    @csrf
                                    <button onclick="return confirm('Apakah pekerjaan ini sudah selesai?')" type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm">
                                        Tandai Selesai
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 text-gray-500">
                            <p>Belum ada pesanan masuk saat ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
