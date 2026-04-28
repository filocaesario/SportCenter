<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-50">

        <div class="mb-8">
            <a href="/">
                <img src="{{ asset('images/SportCGB.png') }}" alt="Logo Sport CGB" class="h-20 w-auto drop-shadow-md transition transform hover:scale-105">
            </a>
        </div>

        <div class="w-full sm:max-w-md px-8 py-10 bg-white shadow-[0_10px_40px_-15px_rgba(0,0,0,0.1)] overflow-hidden sm:rounded-3xl border border-gray-100">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-black text-gray-800">Selamat Datang</h2>
                <p class="text-sm text-gray-400 mt-1">Silakan masuk untuk melanjutkan booking</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <label for="email" class="block font-bold text-xs uppercase tracking-widest text-gray-500 mb-2">Email</label>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus
                           class="block w-full rounded-xl border-gray-200 focus:border-[#00a859] focus:ring focus:ring-[#00a859] focus:ring-opacity-20 transition" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-6">
                    <label for="password" class="block font-bold text-xs uppercase tracking-widest text-gray-500 mb-2">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="block w-full rounded-xl border-gray-200 focus:border-[#00a859] focus:ring focus:ring-[#00a859] focus:ring-opacity-20 transition" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mt-6 flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#00a859] shadow-sm focus:ring-[#00a859]" name="remember">
                        <span class="ms-2 text-sm text-gray-500 italic">Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-xs font-bold text-[#00a859] hover:underline" href="{{ route('password.request') }}">
                            Lupa sandi?
                        </a>
                    @endif
                </div>

                <div class="mt-8">
                    <button class="w-full flex justify-center items-center py-4 bg-[#00a859] hover:bg-[#008f4c] text-white font-black rounded-2xl shadow-lg transition transform hover:-translate-y-0.5 active:scale-95 uppercase tracking-widest text-xs">
                        Masuk Ke Akun
                    </button>
                </div>

                <div class="mt-8 text-center border-t border-gray-50 pt-6">
                    <p class="text-sm text-gray-400">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-[#00a859] font-bold hover:underline">Daftar Sekarang</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
