<x-guest-layout>
    <div class="flex flex-col items-center pt-6 sm:pt-0">
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white overflow-hidden sm:rounded-lg">
            <div class="text-center mb-8">
                <a href="/" class="text-3xl font-extrabold text-slate-800">
                    Bantu<span class="text-[#de2169]">ApaAja</span>
                </a>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
                    <input id="email" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-[#de2169] focus:ring focus:ring-[#de2169] focus:ring-opacity-20" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Masukkan email" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    <p class="text-xs text-gray-400 mt-1">Contoh: nama@email.com</p>
                </div>

                <!-- Password -->
                <div class="mb-2">
                    <label for="password" class="block font-medium text-sm text-gray-700">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm focus:border-[#de2169] focus:ring focus:ring-[#de2169] focus:ring-opacity-20" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" />
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end mb-6">
                    @if (Route::has('password.request'))
                        <a class="text-sm font-semibold text-[#de2169] hover:underline" href="{{ route('password.request') }}">
                            Lupa Kata Sandi?
                        </a>
                    @endif
                </div>

                <div class="flex flex-col gap-4">
                    <button type="submit" class="w-full justify-center bg-[#de2169] hover:bg-[#c21958] text-white font-bold py-3 px-4 rounded-md transition-colors text-sm">
                        Masuk
                    </button>

                    <div class="relative flex py-2 items-center">
                        <div class="flex-grow border-t border-gray-200"></div>
                        <span class="flex-shrink-0 mx-4 text-gray-400 text-xs">atau masuk menggunakan</span>
                        <div class="flex-grow border-t border-gray-200"></div>
                    </div>

                    <button type="button" class="w-full flex justify-center items-center gap-2 bg-white border border-gray-300 text-gray-700 font-semibold py-2.5 px-4 rounded-md hover:bg-gray-50 transition-colors text-sm">
                        <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M20.283 10.356h-8.327v3.451h4.792c-.446 2.193-2.313 3.453-4.792 3.453a5.27 5.27 0 0 1-5.279-5.28 5.27 5.27 0 0 1 5.279-5.279c1.259 0 2.397.447 3.29 1.178l2.6-2.599c-1.584-1.381-3.615-2.233-5.89-2.233a8.908 8.908 0 0 0-8.934 8.934 8.907 8.907 0 0 0 8.934 8.934c4.467 0 8.529-3.249 8.529-8.934 0-.528-.081-1.097-.202-1.625z"></path></svg>
                        Google
                    </button>
                    <button type="button" class="w-full flex justify-center items-center gap-2 bg-white border border-gray-300 text-gray-700 font-semibold py-2.5 px-4 rounded-md hover:bg-gray-50 transition-colors text-sm">
                        <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.04C6.5 2.04 2 6.53 2 12.06C2 17.06 5.66 21.21 10.44 21.96V14.96H7.9V12.06H10.44V9.85C10.44 7.34 11.93 5.96 14.22 5.96C15.31 5.96 16.45 6.15 16.45 6.15V8.62H15.19C13.95 8.62 13.56 9.39 13.56 10.18V12.06H16.34L15.89 14.96H13.56V21.96A10 10 0 0 0 22 12.06C22 6.53 17.5 2.04 12 2.04Z"></path></svg>
                        Facebook
                    </button>

                    <p class="text-center text-sm text-gray-600 mt-4">
                        Belum terdaftar? <a href="{{ route('register') }}" class="text-[#de2169] font-semibold hover:underline">Daftar</a>
                    </p>
                    <p class="text-center text-xs text-gray-500 mt-2">
                        Lihat <a href="#" class="text-[#de2169] hover:underline">kebijakan dan privasi</a>.
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
