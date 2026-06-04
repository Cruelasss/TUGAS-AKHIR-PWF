<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Superadmin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if (session('success'))
                <div class="p-4 bg-emerald-50 text-emerald-700 rounded-xl border border-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl">
                <div class="p-6 border-b border-gray-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-slate-800">Verifikasi Vendor (Menunggu Persetujuan)</h3>
                    <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-bold">{{ $pendingVendors->count() }} Pending</span>
                </div>
                
                <div class="p-6 divide-y divide-gray-100">
                    @forelse ($pendingVendors as $vendor)
                        <div class="py-6 flex flex-col md:flex-row gap-6 items-start justify-between">
                            <div class="flex-1">
                                <h4 class="text-xl font-bold text-gray-900 mb-1">{{ $vendor->business_name }}</h4>
                                <p class="text-sm text-gray-500 mb-2">{{ $vendor->business_email }} | {{ $vendor->phone_number }}</p>
                                <p class="text-xs text-gray-600 bg-gray-50 p-3 rounded-lg border border-gray-100 mb-3">
                                    <strong>Kategori:</strong> {{ $vendor->category_id }}<br>
                                    <strong>Alamat:</strong> {{ $vendor->full_address }}, {{ $vendor->city }}
                                </p>
                            </div>
                            
                            <div class="flex gap-2">
                                <form action="{{ route('admin.vendor.approve', $vendor->id) }}" method="POST">
                                    @csrf
                                    <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm">
                                        Setujui
                                    </button>
                                </form>
                                <form action="{{ route('admin.vendor.reject', $vendor->id) }}" method="POST">
                                    @csrf
                                    <button class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 text-gray-500">
                            <p>Tidak ada vendor yang menunggu persetujuan.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Disputed Tasks -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl mt-8">
                <div class="p-6 border-b border-gray-100 bg-red-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-red-800">Tiket Bermasalah (Disputed)</h3>
                    <span class="bg-red-200 text-red-800 px-3 py-1 rounded-full text-xs font-bold">{{ $disputedTasks->count() }} Kasus</span>
                </div>
                
                <div class="p-6 divide-y divide-gray-100">
                    @forelse ($disputedTasks as $task)
                        <div class="py-6 flex flex-col md:flex-row gap-6 items-start justify-between">
                            <div class="flex-1">
                                <h4 class="text-xl font-bold text-gray-900 mb-1">{{ $task->title }}</h4>
                                <p class="text-sm text-gray-500 mb-2">Pelanggan: {{ $task->customer->name }} | Vendor Terpilih: {{ $task->quotations->where('status','accepted')->first()->vendorProfile->business_name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-600 bg-gray-50 p-3 rounded-lg border border-gray-100 mb-3">
                                    <strong>Nilai Transaksi (Escrow):</strong> Rp {{ number_format($task->quotations->where('status','accepted')->first()->amount ?? 0, 0, ',', '.') }}<br>
                                    <strong>Deskripsi Pekerjaan:</strong> {{ $task->description }}
                                </p>
                            </div>
                            
                            <div class="flex gap-2">
                                <form action="{{ route('admin.dispute.resolve', $task->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="refund">
                                    <button onclick="return confirm('Refund dana ke Pelanggan?')" class="bg-slate-600 hover:bg-slate-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm">
                                        Refund Pelanggan
                                    </button>
                                </form>
                                <form action="{{ route('admin.dispute.resolve', $task->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="release">
                                    <button onclick="return confirm('Pencairan paksa ke Vendor?')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition-colors text-sm">
                                        Teruskan ke Vendor
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 text-gray-500">
                            <p>Tidak ada tiket sengketa saat ini. Semua aman!</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
