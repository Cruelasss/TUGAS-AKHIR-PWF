<x-app-layout>
    <div class="bg-slate-50 min-h-screen pb-24">
        <!-- Vendor Header -->
        <div class="bg-white border-b border-slate-200 pt-10 pb-6 mb-8">
            <div class="max-w-4xl mx-auto px-4 text-center">
                <div class="w-24 h-24 bg-pink-50 rounded-full flex items-center justify-center text-[#de2169] text-3xl font-bold mx-auto mb-4 border-4 border-white shadow-sm">
                    {{ substr($vendor->business_name, 0, 1) }}
                </div>
                <h1 class="text-3xl font-extrabold text-slate-900 mb-2">{{ $vendor->business_name }}</h1>
                <div class="flex justify-center items-center text-yellow-400 gap-1 mb-4">
                    <i class="fas fa-star"></i>
                    <span class="text-slate-500 font-medium text-sm ml-2">{{ $vendor->average_rating > 0 ? number_format($vendor->average_rating, 1) : 'Baru' }} ({{ $vendor->ratings()->count() }} review) di {{ $vendor->city_name }}</span>
                </div>
                <p class="text-slate-600 max-w-2xl mx-auto">{{ $vendor->description }}</p>
                <div class="flex flex-wrap justify-center gap-6 text-sm text-slate-600 font-medium mt-6">
                    <div class="flex items-center gap-2"><svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Mitra Terverifikasi</div>
                    <div class="flex items-center gap-2"><svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Garansi Layanan</div>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4">
            <form action="{{ route('checkout.prepare') }}" method="POST" id="booking-form">
                @csrf
                <input type="hidden" name="category_id" value="{{ $vendor->category_id }}">
                <input type="hidden" name="vendor_id" value="{{ $vendor->id }}">

                <!-- Pilih Layanan -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 mb-6 overflow-hidden">
                    <div class="p-6 border-b border-slate-200 flex justify-between items-center">
                        <div>
                            <h2 class="text-lg font-bold text-slate-800">Layanan Tersedia</h2>
                            <p class="text-sm text-slate-500">Pilih layanan yang Anda butuhkan dari mitra ini</p>
                        </div>
                    </div>
                    
                    <div class="divide-y divide-slate-100">
                        @forelse($vendor->services as $index => $sub)
                        <label class="flex items-center p-6 hover:bg-slate-50 cursor-pointer transition-colors">
                            <input type="checkbox" name="services[{{ $sub->id }}]" value="{{ $sub->id }}" data-price="{{ $sub->price }}" data-name="{{ $sub->name }}" class="service-checkbox w-5 h-5 text-[#de2169] focus:ring-[#de2169] border-gray-300 rounded" onchange="updateCart()">
                            <div class="ml-4 flex-1">
                                <h3 class="font-bold text-slate-800 text-sm md:text-base">{{ $sub->name }}</h3>
                                @if($sub->description)
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $sub->description }}</p>
                                @endif
                                <p class="text-sm text-[#de2169] font-semibold mt-1">Rp {{ number_format($sub->price, 0, ',', '.') }}</p>
                            </div>
                        </label>
                        @empty
                        <div class="p-8 text-center text-slate-500">
                            Mitra ini belum menambahkan detail layanannya.
                        </div>
                        @endforelse
                        
                        <!-- Opsi Lainnya -->
                        <label class="flex items-start p-6 hover:bg-slate-50 cursor-pointer transition-colors">
                            <input type="checkbox" name="other_service_checked" id="other_service_checkbox" class="w-5 h-5 text-[#de2169] focus:ring-[#de2169] border-gray-300 rounded mt-1" onchange="toggleOtherServiceInput()">
                            <div class="ml-4 flex-1">
                                <h3 class="font-bold text-slate-800 text-sm md:text-base">Jasa Lainnya (Custom)</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Tidak menemukan jasa yang sesuai? Tambahkan di sini dan negosiasikan harga via WhatsApp.</p>
                                <div id="other_service_input_container" class="mt-3 hidden">
                                    <textarea name="other_service_description" rows="2" class="w-full border-slate-300 rounded-xl focus:border-[#de2169] focus:ring-[#de2169] text-sm" placeholder="Tuliskan detail jasa yang Anda butuhkan..."></textarea>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Hidden inputs for cart data -->
                <input type="hidden" name="selected_services_json" id="hidden_selected_services" value="[]">
                <input type="hidden" name="total_price" id="hidden_total_price" value="0">

                <!-- Kapan Butuh Jasa -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 mb-6 p-6">
                    <h2 class="text-lg font-bold text-slate-800 mb-4">Kapan Anda membutuhkan jasa? <span class="text-[#de2169]">*</span></h2>
                    <input type="date" name="date" class="w-full border border-slate-300 focus:ring-[#de2169] focus:border-[#de2169] rounded-xl p-3 text-slate-700" required value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}">
                </div>

                <!-- Ulasan -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 mb-6 p-6">
                    <h2 class="text-lg font-bold text-slate-800 mb-4">Ulasan Pelanggan</h2>
                    @forelse($vendor->ratings as $rating)
                        <div class="mb-4 pb-4 border-b border-slate-100 last:border-0 last:mb-0 last:pb-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-bold text-sm text-slate-700">{{ $rating->user->name }}</span>
                                <div class="flex text-yellow-400 text-xs">
                                    @for($i=1; $i<=5; $i++)
                                        <i class="fas fa-star {{ $i <= $rating->score ? '' : 'text-slate-200' }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-sm text-slate-600">{{ $rating->review }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 italic">Belum ada ulasan.</p>
                    @endforelse
                </div>

            </form>
        </div>

        <!-- Sticky Footer Checkout -->
        @if($vendor->services->count() > 0)
        <div class="fixed bottom-0 left-0 w-full bg-white border-t border-slate-200 p-4 z-50 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
            <div class="max-w-4xl mx-auto flex items-center justify-between">
                <div>
                    <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider mb-1">Total Tagihan (Escrow)</p>
                    <p class="text-2xl font-extrabold text-[#de2169]" id="display_price">Rp {{ number_format($vendor->services->first()->price ?? 0, 0, ',', '.') }}</p>
                </div>
                <button type="button" onclick="document.getElementById('booking-form').submit()" class="bg-[#de2169] hover:bg-[#c21958] text-white font-bold px-10 py-3.5 rounded-xl transition-colors shadow-md">
                    Pesan Mitra Ini
                </button>
            </div>
        </div>
        @endif
    </div>

    <script>
        function toggleOtherServiceInput() {
            const checkbox = document.getElementById('other_service_checkbox');
            const container = document.getElementById('other_service_input_container');
            if (checkbox.checked) {
                container.classList.remove('hidden');
            } else {
                container.classList.add('hidden');
            }
            updateCart();
        }

        function updateCart() {
            const checkboxes = document.querySelectorAll('.service-checkbox');
            let totalPrice = 0;
            let selectedServices = [];

            checkboxes.forEach(cb => {
                if (cb.checked) {
                    totalPrice += parseFloat(cb.getAttribute('data-price'));
                    selectedServices.push({
                        id: cb.value,
                        name: cb.getAttribute('data-name'),
                        price: parseFloat(cb.getAttribute('data-price'))
                    });
                }
            });

            const otherCheckbox = document.getElementById('other_service_checkbox');
            if (otherCheckbox.checked) {
                const otherDesc = document.querySelector('textarea[name="other_service_description"]').value;
                selectedServices.push({
                    id: 'other',
                    name: 'Jasa Lainnya',
                    price: 0,
                    description: otherDesc
                });
            }

            document.getElementById('hidden_selected_services').value = JSON.stringify(selectedServices);
            document.getElementById('hidden_total_price').value = totalPrice;
            
            // Format to Rupiah
            let formatter = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            });
            
            document.getElementById('display_price').innerText = formatter.format(totalPrice);
        }

        // Add event listener to textarea to update cart when typing
        document.querySelector('textarea[name="other_service_description"]').addEventListener('input', updateCart);
    </script>
</x-app-layout>
