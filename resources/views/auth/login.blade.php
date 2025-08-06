<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-indigo-50 to-purple-100 dark:from-gray-900 dark:to-gray-800">
    

        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white dark:bg-gray-800 shadow-xl overflow-hidden sm:rounded-lg border border-gray-100 dark:border-gray-700 transform transition-all duration-300 hover:shadow-2xl">
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white text-center mb-6">
                Selamat Datang Kembali! 👋
            </h2>
            <p class="text-center text-gray-600 dark:text-gray-400 mb-8">
                Login untuk melanjutkan pengalaman berbelanja Anda.
            </p>

            <x-auth-session-status class="mb-4 text-center" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <x-input-label for="email" :value="__('Alamat Email')" class="text-gray-700 dark:text-gray-300" />
                    <div class="relative mt-1 rounded-md shadow-sm">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <x-text-input id="email" class="block w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-gray-200 dark:placeholder-gray-500 transition duration-150 ease-in-out sm:text-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="anda@contoh.com" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm" />
                </div>

                <div class="mb-4">
                    <x-input-label for="password" :value="__('Kata Sandi')" class="text-gray-700 dark:text-gray-300" />
                    <div class="relative mt-1 rounded-md shadow-sm">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <x-text-input id="password" class="block w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm placeholder-gray-400 focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:text-gray-200 dark:placeholder-gray-500 transition duration-150 ease-in-out sm:text-sm"
                                      type="password"
                                      name="password"
                                      required autocomplete="current-password" placeholder="••••••••" />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm" />
                </div>

                <div class="flex justify-between items-center mb-6">
                    <label for="remember_me" class="inline-flex items-center text-gray-600 dark:text-gray-400 cursor-pointer">
                        <input id="remember_me" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 dark:border-gray-600 rounded" name="remember">
                        <span class="ml-2 text-sm">{{ __('Ingat Saya') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 hover:underline transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                            {{ __('Lupa Kata Sandi Anda?') }}
                        </a>
                    @endif
                </div>

                <div class="flex flex-col items-center justify-end">
                    <x-primary-button class="w-full justify-center py-2.5 px-4 rounded-md text-lg font-semibold bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800 transition duration-150 ease-in-out shadow-lg transform hover:scale-105">
                        <i class="fas fa-sign-in-alt mr-2"></i> {{ __('Masuk') }}
                    </x-primary-button>

                    <p class="mt-6 text-sm text-gray-600 dark:text-gray-400">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 hover:underline transition duration-150 ease-in-out">
                            Daftar Sekarang
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    {{-- Script untuk Font Awesome Icons (jika belum dimuat global) --}}
    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-guest-layout>