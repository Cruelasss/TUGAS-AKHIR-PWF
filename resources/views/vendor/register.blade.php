<x-app-layout>
    <div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8 bg-white">
        
        <div class="text-center mb-10">
            <h1 class="text-2xl font-bold text-slate-800">Buat Profil Usaha Baru</h1>
        </div>

        <!-- Progress Bar -->
        <div class="relative max-w-2xl mx-auto mb-16">
            <div class="overflow-hidden h-0.5 mb-4 text-xs flex bg-gray-200">
                <div style="width: 10%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-[#46A7B3]"></div>
            </div>
            <div class="flex justify-between w-full absolute -top-1.5">
                <div class="text-center w-1/3 relative">
                    <div class="w-3 h-3 bg-[#46A7B3] rounded-full mx-auto ring-4 ring-white"></div>
                    <span class="text-[10px] text-[#46A7B3] mt-2 block font-semibold">Detail Profil Bisnis</span>
                </div>
                <div class="text-center w-1/3 relative">
                    <div class="w-3 h-3 bg-gray-300 rounded-full mx-auto ring-4 ring-white"></div>
                    <span class="text-[10px] text-gray-400 mt-2 block">Album / Portfolio Bisnis Anda</span>
                </div>
                <div class="text-center w-1/3 relative">
                    <div class="w-3 h-3 bg-gray-300 rounded-full mx-auto ring-4 ring-white"></div>
                    <span class="text-[10px] text-gray-400 mt-2 block">Informasi Tambahan</span>
                </div>
            </div>
        </div>

        <form action="{{ route('vendor.store') }}" method="POST" enctype="multipart/form-data" class="border border-gray-200 p-8 sm:p-12 pb-16 relative">
            @csrf

            <!-- Upload Logo Section -->
            <div class="flex flex-col items-center justify-center mb-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 relative overflow-hidden group border-2 border-gray-200">
                    <img id="img-logo" src="" class="absolute inset-0 w-full h-full object-cover hidden z-0">
                    <svg id="plus-logo" class="w-12 h-12 text-gray-300 z-10 relative" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <!-- Action Overlay for Logo -->
                    <div id="actions-logo" class="absolute inset-0 bg-black/50 hidden flex-col items-center justify-center gap-2 z-30 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button type="button" onclick="removeFile('logo')" class="bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded shadow-sm hover:bg-red-600">Hapus</button>
                    </div>
                </div>
                <div class="relative overflow-hidden inline-block border border-[#46A7B3] bg-white text-[#46A7B3] px-6 py-2 cursor-pointer mb-4 hover:bg-gray-50 transition-colors">
                    <span class="text-xs font-semibold">Upload Logo</span>
                    <input type="file" name="logo" id="file-logo" accept="image/*" onchange="handleFileSelect(this, 'logo')" class="absolute left-0 top-0 opacity-0 cursor-pointer w-full h-full">
                </div>
                <div class="border border-gray-200 px-6 py-3 text-center max-w-sm">
                    <p class="text-[10px] text-gray-500 font-medium">Upload logo usaha Anda di sini, dalam format file JPG, JPEG, atau PNG Ukuran minimum: 300px</p>
                </div>
            </div>

            <!-- Informasi Utama -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-slate-800 border-b-2 border-gray-200 pb-2 mb-6">Informasi Utama</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Nama usaha</label>
                        <input type="text" name="business_name" class="w-full border border-[#46A7B3] focus:ring-0 focus:border-[#46A7B3] p-2 text-sm text-gray-500 rounded-none shadow-sm" placeholder="Tuliskan nama usaha Anda" required>
                        <p class="text-[10px] text-gray-400 mt-1">Pastikan nama usaha Anda sudah sesuai. Nama usaha hanya dapat diubah ketika pembuatan profil usaha baru.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Deskripsi usaha</label>
                        <textarea name="description" rows="4" class="w-full border border-[#46A7B3] focus:ring-0 focus:border-[#46A7B3] p-2 text-sm text-gray-400 rounded-none shadow-sm resize-none" placeholder="Deskripsikan usaha Anda agar Customer Anda memahami lebih detail usaha Anda." required></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Kategori jasa</label>
                        <select name="category_id" class="w-full border border-gray-300 focus:ring-0 focus:border-[#46A7B3] p-2 text-sm text-gray-500 rounded-none shadow-sm" required>
                            <option value="">Pilih Kategori</option>
                            <option value="1">Kebersihan (Cleaning Service, Sedot WC)</option>
                            <option value="2">Servis Elektronik (AC, Kulkas, TV, Mesin Cuci)</option>
                            <option value="3">Pertukangan, Ledeng & Renovasi Bangunan</option>
                            <option value="4">Otomotif (Bengkel Panggilan, Cuci Mobil)</option>
                            <option value="5">Event Organizer & Fotografi</option>
                            <option value="6">Jasa Pindahan & Logistik</option>
                            <option value="7">Kecantikan, Spa & Pijat Panggilan</option>
                            <option value="8">IT, Komputer & Jaringan</option>
                            <option value="9">Kategori Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Sub kategori jasa</label>
                        <input type="hidden" name="subcategory_id" value="1">
                        <input type="text" name="subcategory_text" class="w-full border border-gray-300 focus:ring-0 focus:border-[#46A7B3] p-2 text-sm text-gray-400 rounded-none shadow-sm" placeholder="Contoh: Cuci AC Split, Tukang Cat, Pijat Refleksi, dll" required>
                    </div>
                </div>
            </div>

            <!-- Jangkauan Layanan -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-slate-800 border-b-2 border-gray-200 pb-2 mb-6">Jangkauan Layanan</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Provinsi</label>
                        <select name="province" id="province-select" class="w-full border border-gray-300 focus:ring-0 focus:border-[#46A7B3] p-2 text-sm text-gray-700 rounded-none shadow-sm" required>
                            <option value="">Pilih Provinsi</option>
                            @foreach($provinces as $prov)
                                <option value="{{ $prov->code }}">{{ $prov->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Pilih kota / kabupaten</label>
                        <select name="city" id="city-select" class="w-full border border-gray-300 focus:ring-0 focus:border-[#46A7B3] p-2 text-sm text-gray-700 rounded-none shadow-sm" required disabled>
                            <option value="">Pilih Kota / Kabupaten</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Pilih kecamatan</label>
                        <select name="district" id="district-select" class="w-full border border-gray-300 focus:ring-0 focus:border-[#46A7B3] p-2 text-sm text-gray-700 rounded-none shadow-sm" required disabled>
                            <option value="">Pilih Kecamatan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Pilih kelurahan</label>
                        <select name="sub_district" id="village-select" class="w-full border border-gray-300 focus:ring-0 focus:border-[#46A7B3] p-2 text-sm text-gray-700 rounded-none shadow-sm" required disabled>
                            <option value="">Pilih Kelurahan</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Informasi Kontak -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-slate-800 border-b-2 border-gray-200 pb-2 mb-6">Informasi Kontak</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Email</label>
                        <div class="flex items-center gap-2">
                            <input type="email" class="w-1/2 sm:w-1/3 border border-gray-300 focus:ring-0 focus:border-[#46A7B3] p-2 text-sm text-gray-400 rounded-none shadow-sm" placeholder="Email">
                            <button type="button" class="w-6 h-6 rounded-full bg-[#46A7B3] text-white flex items-center justify-center font-bold pb-0.5">+</button>
                        </div>
                        <div class="mt-2 flex items-center gap-2">
                            <input type="checkbox" class="border-gray-300 text-[#46A7B3] focus:ring-0 rounded-sm w-3 h-3">
                            <span class="text-[10px] text-gray-600 font-bold">Saya tidak ingin menerima notifikasi email setiap kali ada permintaan pekerjaan baru.</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">No handphone</label>
                        <div class="flex items-center gap-2 mb-1">
                            <input type="text" name="phone" class="w-1/2 sm:w-1/3 border border-[#46A7B3] focus:ring-0 focus:border-[#46A7B3] p-2 text-sm text-gray-400 rounded-none shadow-sm" placeholder="Nomor Telepon">
                            <button type="button" class="w-6 h-6 rounded-full bg-[#46A7B3] text-white flex items-center justify-center font-bold pb-0.5">+</button>
                        </div>
                        <p class="text-[10px] text-gray-600 font-bold">Anda akan mendapatkan notifikasi SMS di nomor ini</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1">Alamat lengkap</label>
                        <textarea name="address" rows="2" class="w-full border border-gray-300 focus:ring-0 focus:border-[#46A7B3] p-2 text-sm text-gray-400 rounded-none shadow-sm resize-none" placeholder="Alamat Lengkap (Jalan, RT/RW, Patokan)" required></textarea>
                    </div>
                </div>
            </div>

            <!-- Validasi Bisnis -->
            <div class="mb-10">
                <h2 class="text-lg font-bold text-slate-800 border-b-2 border-gray-200 pb-2 mb-6">Validasi Bisnis</h2>
                
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                    <!-- Foto KTP -->
                    <div class="flex flex-col items-center">
                        <div id="preview-container-ktp" class="w-full aspect-square border-2 border-[#46A7B3] flex flex-col items-center justify-center relative bg-white group overflow-hidden">
                            <span class="text-6xl text-[#46A7B3] font-light leading-none z-10" id="plus-ktp">+</span>
                            <img id="img-ktp" src="" class="absolute inset-0 w-full h-full object-cover hidden z-0">
                            <input type="file" name="ktp_file" id="file-ktp" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" accept="image/*" onchange="handleFileSelect(this, 'ktp')">
                            
                            <!-- Action Overlay -->
                            <div id="actions-ktp" class="absolute inset-0 bg-black/50 hidden flex-col items-center justify-center gap-2 z-30 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button type="button" onclick="document.getElementById('file-ktp').click()" class="bg-white text-gray-800 text-xs font-bold px-3 py-1 rounded shadow-sm hover:bg-gray-100">Ganti</button>
                                <button type="button" onclick="removeFile('ktp')" class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded shadow-sm hover:bg-red-600">Hapus</button>
                            </div>
                        </div>
                        <span class="text-[10px] text-gray-700 font-bold mt-2 text-center">Foto/scan KTP*</span>
                    </div>
                    
                    <!-- Foto Diri dgn KTP -->
                    <div class="flex flex-col items-center">
                        <div id="preview-container-ktp_selfie" class="w-full aspect-square border-2 border-[#46A7B3] flex flex-col items-center justify-center relative bg-white group overflow-hidden">
                            <span class="text-6xl text-[#46A7B3] font-light leading-none z-10" id="plus-ktp_selfie">+</span>
                            <img id="img-ktp_selfie" src="" class="absolute inset-0 w-full h-full object-cover hidden z-0">
                            <input type="file" name="ktp_selfie_file" id="file-ktp_selfie" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" accept="image/*" onchange="handleFileSelect(this, 'ktp_selfie')">
                            
                            <!-- Action Overlay -->
                            <div id="actions-ktp_selfie" class="absolute inset-0 bg-black/50 hidden flex-col items-center justify-center gap-2 z-30 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button type="button" onclick="document.getElementById('file-ktp_selfie').click()" class="bg-white text-gray-800 text-xs font-bold px-3 py-1 rounded shadow-sm hover:bg-gray-100">Ganti</button>
                                <button type="button" onclick="removeFile('ktp_selfie')" class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded shadow-sm hover:bg-red-600">Hapus</button>
                            </div>
                        </div>
                        <span class="text-[10px] text-gray-700 font-bold mt-2 text-center">Foto diri bersama KTP*</span>
                    </div>

                    <!-- SKCK -->
                    <div class="flex flex-col items-center">
                        <div id="preview-container-skck" class="w-full aspect-square border-2 border-[#46A7B3] flex flex-col items-center justify-center relative bg-white group overflow-hidden">
                            <span class="text-6xl text-[#46A7B3] font-light leading-none z-10" id="plus-skck">+</span>
                            <img id="img-skck" src="" class="absolute inset-0 w-full h-full object-cover hidden z-0">
                            <input type="file" name="skck_file" id="file-skck" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" accept="image/*" onchange="handleFileSelect(this, 'skck')">
                            
                            <!-- Action Overlay -->
                            <div id="actions-skck" class="absolute inset-0 bg-black/50 hidden flex-col items-center justify-center gap-2 z-30 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button type="button" onclick="document.getElementById('file-skck').click()" class="bg-white text-gray-800 text-xs font-bold px-3 py-1 rounded shadow-sm hover:bg-gray-100">Ganti</button>
                                <button type="button" onclick="removeFile('skck')" class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded shadow-sm hover:bg-red-600">Hapus</button>
                            </div>
                        </div>
                        <span class="text-[10px] text-gray-700 font-bold mt-2 text-center leading-tight">Surat Keterangan Catatan Kepolisian (SKCK)*</span>
                    </div>

                    <!-- Surat Domisili -->
                    <div class="flex flex-col items-center">
                        <div id="preview-container-domicile" class="w-full aspect-square border-2 border-[#46A7B3] flex flex-col items-center justify-center relative bg-white group overflow-hidden">
                            <span class="text-6xl text-[#46A7B3] font-light leading-none z-10" id="plus-domicile">+</span>
                            <img id="img-domicile" src="" class="absolute inset-0 w-full h-full object-cover hidden z-0">
                            <input type="file" name="domicile_file" id="file-domicile" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" accept="image/*" onchange="handleFileSelect(this, 'domicile')">
                            
                            <!-- Action Overlay -->
                            <div id="actions-domicile" class="absolute inset-0 bg-black/50 hidden flex-col items-center justify-center gap-2 z-30 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button type="button" onclick="document.getElementById('file-domicile').click()" class="bg-white text-gray-800 text-xs font-bold px-3 py-1 rounded shadow-sm hover:bg-gray-100">Ganti</button>
                                <button type="button" onclick="removeFile('domicile')" class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded shadow-sm hover:bg-red-600">Hapus</button>
                            </div>
                        </div>
                        <span class="text-[10px] text-gray-700 font-bold mt-2 text-center leading-tight">Foto/scan surat domisili dari kelurahan**</span>
                    </div>

                    <!-- Foto KK -->
                    <div class="flex flex-col items-center">
                        <div id="preview-container-kk" class="w-full aspect-square border-2 border-[#46A7B3] flex flex-col items-center justify-center relative bg-white group overflow-hidden">
                            <span class="text-6xl text-[#46A7B3] font-light leading-none z-10" id="plus-kk">+</span>
                            <img id="img-kk" src="" class="absolute inset-0 w-full h-full object-cover hidden z-0">
                            <input type="file" name="kk_file" id="file-kk" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" accept="image/*" onchange="handleFileSelect(this, 'kk')">
                            
                            <!-- Action Overlay -->
                            <div id="actions-kk" class="absolute inset-0 bg-black/50 hidden flex-col items-center justify-center gap-2 z-30 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button type="button" onclick="document.getElementById('file-kk').click()" class="bg-white text-gray-800 text-xs font-bold px-3 py-1 rounded shadow-sm hover:bg-gray-100">Ganti</button>
                                <button type="button" onclick="removeFile('kk')" class="bg-red-500 text-white text-xs font-bold px-3 py-1 rounded shadow-sm hover:bg-red-600">Hapus</button>
                            </div>
                        </div>
                        <span class="text-[10px] text-gray-700 font-bold mt-2 text-center">Foto KK</span>
                    </div>
                </div>

                <div class="mt-4 space-y-1">
                    <p class="text-[10px] text-[#de2169] font-bold">*Wajib diisi</p>
                    <p class="text-[10px] text-[#de2169] font-bold">**Wajib untuk kategori Servis Peralatan Elektronik, Jasa Rumah Tangga, Perbaikan Rumah & Renovasi, Arsitek & Interior Spesialis</p>
                </div>
            </div>

            <div class="text-center mt-12 mb-4">
                <button type="submit" class="bg-[#de2169] hover:bg-[#c21958] text-white font-bold py-3 px-12 rounded-sm text-sm transition-colors shadow-md">
                    Simpan dan Lanjutkan
                </button>
            </div>
            
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const provinceSelect = document.getElementById('province-select');
            const citySelect = document.getElementById('city-select');
            const districtSelect = document.getElementById('district-select');
            const villageSelect = document.getElementById('village-select');

            provinceSelect.addEventListener('change', function() {
                let provinceCode = this.value;
                citySelect.innerHTML = '<option value="">Pilih Kota / Kabupaten</option>';
                districtSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                villageSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
                citySelect.disabled = true;
                districtSelect.disabled = true;
                villageSelect.disabled = true;

                if (provinceCode) {
                    fetch('/api/regions/cities?province_code=' + provinceCode)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(city => {
                                citySelect.innerHTML += `<option value="${city.code}">${city.name}</option>`;
                            });
                            citySelect.disabled = false;
                        });
                }
            });

            citySelect.addEventListener('change', function() {
                let cityCode = this.value;
                districtSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                villageSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
                districtSelect.disabled = true;
                villageSelect.disabled = true;

                if (cityCode) {
                    fetch('/api/regions/districts?city_code=' + cityCode)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(district => {
                                districtSelect.innerHTML += `<option value="${district.code}">${district.name}</option>`;
                            });
                            districtSelect.disabled = false;
                        });
                }
            });

            districtSelect.addEventListener('change', function() {
                let districtCode = this.value;
                villageSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
                villageSelect.disabled = true;

                if (districtCode) {
                    fetch('/api/regions/villages?district_code=' + districtCode)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(village => {
                                villageSelect.innerHTML += `<option value="${village.code}">${village.name}</option>`;
                            });
                            villageSelect.disabled = false;
                        });
                }
            });
        });

        // File Preview Logic
        function handleFileSelect(input, type) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    document.getElementById('img-' + type).src = e.target.result;
                    document.getElementById('img-' + type).classList.remove('hidden');
                    document.getElementById('plus-' + type).classList.add('hidden');
                    document.getElementById('actions-' + type).classList.remove('hidden');
                    document.getElementById('actions-' + type).classList.add('flex');
                    
                    showToast('Dokumen berhasil diunggah!');
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        function removeFile(type) {
            document.getElementById('file-' + type).value = '';
            document.getElementById('img-' + type).src = '';
            document.getElementById('img-' + type).classList.add('hidden');
            document.getElementById('plus-' + type).classList.remove('hidden');
            
            let actions = document.getElementById('actions-' + type);
            actions.classList.add('hidden');
            actions.classList.remove('flex');
        }

        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-4 right-4 bg-emerald-500 text-white px-6 py-3 rounded-xl shadow-2xl flex items-center gap-3 transform translate-y-20 opacity-0 transition-all duration-300 z-50';
            toast.innerHTML = `
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm">${message}</span>
            `;
            document.body.appendChild(toast);
            
            // Animate in
            setTimeout(() => {
                toast.classList.remove('translate-y-20', 'opacity-0');
            }, 100);
            
            // Animate out
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    </script>
</x-app-layout>
