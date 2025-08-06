<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4 animate__animated animate__fadeInDown">
            <i class="fas fa-user-circle text-blue-600 text-4xl"></i> {{-- Icon for profile --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Profil Pengguna') }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">Kelola informasi akun dan preferensi Anda.</p> {{-- Revisi teks deskripsi --}}
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Card: Update Profile Information Form --}}
            <div class="p-4 sm:p-8 bg-white rounded-2xl shadow-xl border border-gray-100 transform hover:shadow-2xl transition-shadow duration-300 animate__animated animate__fadeInUp animate__delay-0-3s">
                <div class="max-w-xl mx-auto"> {{-- Menambahkan mx-auto agar konten form terpusat dalam card --}}
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 pb-4 border-b border-gray-200">
                        <i class="fas fa-user-edit text-blue-500 mr-3"></i> Informasi Profil Anda
                    </h3>
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Card: Update Password Form --}}
            <div class="p-4 sm:p-8 bg-white rounded-2xl shadow-xl border border-gray-100 transform hover:shadow-2xl transition-shadow duration-300 animate__animated animate__fadeInUp animate__delay-0-6s">
                <div class="max-w-xl mx-auto"> {{-- Menambahkan mx-auto agar konten form terpusat dalam card --}}
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 pb-4 border-b border-gray-200">
                        <i class="fas fa-key text-blue-500 mr-3"></i> Perbarui Kata Sandi
                    </h3>
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Card: Delete User Form --}}
            <div class="p-4 sm:p-8 bg-white rounded-2xl shadow-xl border border-gray-100 transform hover:shadow-2xl transition-shadow duration-300 animate__animated animate__fadeInUp animate__delay-0-9s">
                <div class="max-w-xl mx-auto"> {{-- Menambahkan mx-auto agar konten form terpusat dalam card --}}
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 pb-4 border-b border-gray-200">
                        <i class="fas fa-user-slash text-red-500 mr-3"></i> Hapus Akun
                    </h3>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> {{-- Perbaiki 'xintegrity' --}}
    @endpush
</x-app-layout>
