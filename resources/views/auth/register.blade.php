<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-50">

        <div class="mb-6">
            <a href="/">
                <img src="{{ asset('images/SportCGB.png') }}" alt="Logo Sport CGB" class="h-16 w-auto drop-shadow-sm">
            </a>
        </div>

        <div class="w-full sm:max-w-md px-8 py-10 bg-white shadow-[0_10px_40px_-15px_rgba(0,0,0,0.1)] overflow-hidden sm:rounded-3xl border border-gray-100">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-black text-gray-800 tracking-tight">Buat Akun Baru</h2>
                <p class="text-sm text-gray-400 mt-1">Bergabunglah dengan komunitas Sport CGB</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div>
                    <label for="name" class="block font-bold text-xs uppercase tracking-widest text-gray-500 mb-1">Nama Lengkap</label>
                    <input id="name" type="text" name="name" :value="old('name')" required autofocus
                           class="block w-full rounded-xl border-gray-200 focus:border-[#00a859] focus:ring-[#00a859] focus:ring-opacity-20 transition" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label for="email" class="block font-bold text-xs uppercase tracking-widest text-gray-500 mb-1">Alamat Email</label>
                    <input id="email" type="email" name="email" :value="old('email')" required
                           class="block w-full rounded-xl border-gray-200 focus:border-[#00a859] focus:ring-[#00a859] focus:ring-opacity-20 transition" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label for="password" class="block font-bold text-xs uppercase tracking-widest text-gray-500 mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           class="block w-full rounded-xl border-gray-200 focus:border-[#00a859] focus:ring-[#00a859] focus:ring-opacity-20 transition" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <label for="password_confirmation" class="block font-bold text-xs uppercase tracking-widest text-gray-500 mb-1">Konfirmasi Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="block w-full rounded-xl border-gray-200 focus:border-[#00a859] focus:ring-[#00a859] focus:ring-opacity-20 transition" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="mt-8 flex flex-col space-y-4">
                    <button class="w-full flex justify-center items-center py-4 bg-[#00a859] hover:bg-[#008f4c] text-white font-black rounded-2xl shadow-lg transition transform hover:-translate-y-0.5 active:scale-95 uppercase tracking-widest text-xs">
                        Daftar Akun
                    </button>

                    <a class="text-center text-sm font-bold text-gray-400 hover:text-[#00a859] transition" href="{{ route('login') }}">
                        Sudah punya akun? Masuk di sini
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
