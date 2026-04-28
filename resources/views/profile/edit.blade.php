<x-app-layout>
    <x-slot name="header">
        Profil Akun Saya
    </x-slot>

    <div class="mb-8 pl-2 border-l-4 border-[#10B981]">
        <h3 class="text-xl font-black text-[#4A3728]">Pengaturan Pribadi</h3>
        <p class="text-gray-500 text-sm mt-1">Kelola data diri dan keamanan akun Anda agar selalu terbarui.</p>
    </div>

    <div class="space-y-6 pb-10">
        <div class="p-6 sm:p-10 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-3xl border border-gray-100 transition hover:shadow-lg hover:border-[#10B981]/30">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-6 sm:p-10 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] rounded-3xl border border-gray-100 transition hover:shadow-lg hover:border-[#10B981]/30">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-6 sm:p-10 bg-red-50 shadow-[0_8px_30px_rgb(239,68,68,0.1)] rounded-3xl border border-red-100 transition">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
