<!-- resources/views/layouts/navigation.blade.php -->

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo / Nama Toko -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        {{-- Anda bisa mengganti ini dengan <x-application-logo class="block h-9 w-auto fill-current text-gray-800" /> jika menggunakan logo SVG --}}
                        <span class="text-2xl font-bold text-gray-800 hover:text-gray-900 transition duration-150 ease-in-out">Toko Ci Lusi</span>
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    @auth
                        @if (!Auth::user()->is_admin) {{-- Tautan untuk pengguna non-admin --}}
                            <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                                <i class="fas fa-home mr-2"></i> {{ __('Beranda') }}
                            </x-nav-link>
                            <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.index')">
                                <i class="fas fa-boxes mr-2"></i> {{ __('Produk') }}
                            </x-nav-link>
                            <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.index')">
                                <i class="fas fa-shopping-cart mr-2"></i> {{ __('Keranjang') }}
                            </x-nav-link>
                            <x-nav-link :href="route('user.orders.index')" :active="request()->routeIs('user.orders.index')">
                                <i class="fas fa-receipt mr-2"></i> {{ __('Pesanan Saya') }}
                            </x-nav-link>
                            {{-- Tautan About dan Contact untuk pengguna biasa --}}
                            <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                                <i class="fas fa-info-circle mr-2"></i> {{ __('Tentang Kami') }}
                            </x-nav-link>
                            <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                                <i class="fas fa-headset mr-2"></i> {{ __('Kontak') }}
                            </x-nav-link>
                        @else {{-- Tautan untuk admin --}}
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                                <i class="fas fa-user-shield mr-2"></i> {{ __('Admin Dashboard') }}
                            </x-nav-link>
                        @endif
                    @else {{-- Tautan untuk tamu (belum login) --}}
                        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                            <i class="fas fa-home mr-2"></i> {{ __('Beranda') }}
                        </x-nav-link>
                        <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.index')">
                            <i class="fas fa-boxes mr-2"></i> {{ __('Produk') }}
                        </x-nav-link>
                        {{-- Tautan About dan Contact untuk tamu --}}
                        <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                            <i class="fas fa-info-circle mr-2"></i> {{ __('Tentang Kami') }}
                        </x-nav-link>
                        <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                            <i class="fas fa-headset mr-2"></i> {{ __('Kontak') }}
                        </x-nav-link>
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown / Auth Links -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                @auth
                    {{-- Dropdown for authenticated users --}}
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-full
                                        font-bold text-gray-700 bg-gray-100 hover:bg-gray-200
                                        focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                                        transition ease-in-out duration-150
                                        transform hover:scale-105 active:scale-95
                                        shadow-sm hover:shadow-md">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ml-2">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-full
                                            font-bold text-gray-700 bg-blue-100 hover:bg-blue-200
                                            focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                                            transition ease-in-out duration-150
                                            transform hover:scale-105 active:scale-95
                                            shadow-sm hover:shadow-md">
                                    {{ __('Profile') }}
                                </button>
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                                onclick="event.preventDefault(); this.closest('form').submit();">
                                    <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-full
                                                font-bold text-gray-700 bg-red-100 hover:bg-red-200
                                                focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                                                transition ease-in-out duration-150
                                                transform hover:scale-105 active:scale-95
                                                shadow-sm hover:shadow-md">
                                        {{ __('Log Out') }}
                                    </button>
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    {{-- Login/Register buttons for guest users --}}
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-2
                                    bg-blue-600 border border-transparent rounded-full
                                    font-bold text-white text-base
                                    shadow-md hover:shadow-lg
                                    transition ease-in-out duration-200
                                    transform hover:scale-105 active:scale-95
                                    hover:bg-blue-700">
                            {{ __('Log in') }}
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-2
                                            bg-green-600 border border-transparent rounded-full
                                            font-bold text-white text-base
                                            shadow-md hover:shadow-lg
                                            transition ease-in-out duration-200
                                            transform hover:scale-105 active:scale-95
                                            hover:bg-green-700">
                                {{ __('Register') }}
                            </a>
                        @endif
                    </div>
                @endauth
            </div>

            <!-- Hamburger (Mobile Menu Toggle) -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                @if (!Auth::user()->is_admin) {{-- Tautan untuk pengguna non-admin di mobile --}}
                    <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        <i class="fas fa-home mr-2"></i> {{ __('Beranda') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.index')">
                        <i class="fas fa-boxes mr-2"></i> {{ __('Produk') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.index')">
                        <i class="fas fa-shopping-cart mr-2"></i> {{ __('Keranjang') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('user.orders.index')" :active="request()->routeIs('user.orders.index')">
                        <i class="fas fa-receipt mr-2"></i> {{ __('Pesanan Saya') }}
                    </x-responsive-nav-link>
                    {{-- Tautan About dan Contact untuk pengguna biasa di mobile --}}
                    <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
                        <i class="fas fa-info-circle mr-2"></i> {{ __('Tentang Kami') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                        <i class="fas fa-headset mr-2"></i> {{ __('Kontak') }}
                    </x-responsive-nav-link>
                @else {{-- Tautan untuk admin di mobile --}}
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        <i class="fas fa-user-shield mr-2"></i> {{ __('Admin Dashboard') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
                        <i class="fas fa-box-open mr-2"></i> {{ __('Kelola Produk') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.orders.index')" :active="request()->routeIs('admin.orders.*')">
                        <i class="fas fa-clipboard-list mr-2"></i> {{ __('Kelola Pesanan') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                        <i class="fas fa-users-cog mr-2"></i> {{ __('Kelola Pengguna') }}
                    </x-responsive-nav-link>
                @endif
            @else {{-- Tautan untuk tamu (belum login) di mobile --}}
                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                    <i class="fas fa-home mr-2"></i> {{ __('Beranda') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.index')">
                    <i class="fas fa-boxes mr-2"></i> {{ __('Produk') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.index')">
                    <i class="fas fa-shopping-cart mr-2"></i> {{ __('Keranjang') }}
                </x-responsive-nav-link>
                {{-- Tautan About dan Contact untuk tamu di mobile --}}
                <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
                    <i class="fas fa-info-circle mr-2"></i> {{ __('Tentang Kami') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('contact')" :active="request()->routeIs('contact')">
                    <i class="fas fa-headset mr-2"></i> {{ __('Kontak') }}
                </x-responsive-nav-link>
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            @auth
                {{-- User Info in Responsive Menu --}}
                <div class="px-4">
                    <div class="font-bold text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    {{-- Responsive Profile Link --}}
                    <x-responsive-nav-link :href="route('profile.edit')"
                                           class="block w-full text-left py-2 px-4 rounded-lg
                                                  text-gray-700 hover:bg-blue-500 hover:text-white
                                                  transition duration-150 ease-in-out">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        {{-- Responsive Log Out Link --}}
                        <x-responsive-nav-link :href="route('logout')"
                                               onclick="event.preventDefault(); this.closest('form').submit();"
                                               class="block w-full text-left py-2 px-4 rounded-lg
                                                      text-red-700 hover:bg-red-500 hover:text-white
                                                      transition duration-150 ease-in-out">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                {{-- Responsive Login/Register buttons for guest users --}}
                <div class="space-y-1 px-4">
                    <x-responsive-nav-link :href="route('login')"
                                           class="block w-full text-center py-2 rounded-lg
                                                  bg-blue-600 text-white font-bold
                                                  hover:bg-blue-700 transition duration-150">
                        Log in
                    </x-responsive-nav-link>
                    @if (Route::has('register'))
                        <x-responsive-nav-link :href="route('register')"
                                               class="block w-full text-center py-2 rounded-lg mt-2
                                                      bg-green-600 text-white font-bold
                                                      hover:bg-green-700 transition duration-150">
                            Register
                        </x-responsive-nav-link>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</nav>
