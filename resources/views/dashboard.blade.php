<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4"> {{-- Tambahkan flexbox untuk ikon di header --}}
            <i class="fas fa-home text-blue-600 text-4xl"></i> {{-- Icon for home/dashboard --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight"> {{-- Font lebih bold dan besar --}}
                    {{ __('Selamat Datang,') }} <span class="text-blue-600">{{ Auth::user()->name ?? 'Pengguna' }}</span>!
                </h2>
                <p class="mt-1 text-lg text-gray-600">Jelajahi berbagai pilihan air minum berkualitas dan kelola pesanan Anda.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen"> {{-- Consistent gradient background --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 p-6 sm:p-8"> {{-- Modern card styling --}}
                <div class="text-gray-900">
                    <div class="flex items-center space-x-4 mb-6">
                        <i class="fas fa-check-circle text-green-500 text-4xl flex-shrink-0"></i> {{-- Ikon centang lebih besar --}}
                        <p class="text-2xl font-semibold text-gray-800">
                            {{ __('Anda berhasil masuk ke akun Anda.') }}
                        </p>
                    </div>

                    <p class="text-gray-600 mb-8 leading-relaxed text-lg"> {{-- Teks lebih besar dan mudah dibaca --}}
                        Selamat datang kembali di toko air minum kami! Di sini Anda bisa melihat produk terbaru, melacak pesanan Anda, dan mengelola profil Anda. Mari jelajahi!
                    </p>

                    {{-- Bagian Kartu Informasi/Aksi Cepat --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <a href="{{ route('products.index') }}" class="block p-6 bg-blue-50 rounded-lg shadow-md hover:shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-1 border border-blue-200 group flex flex-col items-center text-center"> {{-- Added group, flex-col, items-center, text-center --}}
                            <i class="fas fa-water text-blue-600 text-5xl mb-4 group-hover:text-blue-700 transition-colors"></i> {{-- Icon larger --}}
                            <h3 class="text-xl font-semibold text-blue-800 mb-2 group-hover:text-blue-900">Lihat Produk</h3>
                            <p class="text-blue-700 text-sm">Temukan berbagai pilihan air minum berkualitas.</p>
                        </a>

                        <a href="{{ route('user.orders.index') }}" class="block p-6 bg-green-50 rounded-lg shadow-md hover:shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-1 border border-green-200 group flex flex-col items-center text-center">
                            <i class="fas fa-history text-green-600 text-5xl mb-4 group-hover:text-green-700 transition-colors"></i>
                            <h3 class="text-xl font-semibold text-green-800 mb-2 group-hover:text-green-900">Riwayat Pesanan</h3>
                            <p class="text-green-700 text-sm">Lacak status pesanan Anda sebelumnya.</p>
                        </a>

                        <a href="{{ route('profile.edit') }}" class="block p-6 bg-purple-50 rounded-lg shadow-md hover:shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-1 border border-purple-200 group flex flex-col items-center text-center">
                            <i class="fas fa-user-circle text-purple-600 text-5xl mb-4 group-hover:text-purple-700 transition-colors"></i>
                            <h3 class="text-xl font-semibold text-purple-800 mb-2 group-hover:text-purple-900">Edit Profil</h3>
                            <p class="text-purple-700 text-sm">Perbarui informasi akun Anda.</p>
                        </a>
                    </div>

                    {{-- Opsional: Bagian untuk Admin --}}
                    @if (Auth::user()->is_admin ?? false) {{-- Add null coalescing for safety --}}
                        <div class="mt-10 border-t border-gray-200 pt-8">
                            <h3 class="font-bold text-2xl text-gray-800 mb-4 flex items-center"> {{-- Added flex items-center --}}
                                <i class="fas fa-crown text-yellow-500 mr-3"></i> Akses Cepat Admin
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <a href="{{ route('admin.products.index') }}" class="block p-6 bg-red-50 rounded-lg shadow-md hover:shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-1 border border-red-200 group flex flex-col items-center text-center">
                                    <i class="fas fa-cubes text-red-600 text-5xl mb-4 group-hover:text-red-700 transition-colors"></i>
                                    <h3 class="text-xl font-semibold text-red-800 mb-2 group-hover:text-red-900">Kelola Produk</h3>
                                    <p class="text-red-700 text-sm">Tambah, edit, atau hapus produk air minum.</p>
                                </a>
                                <a href="{{ route('admin.orders.index') }}" class="block p-6 bg-yellow-50 rounded-lg shadow-md hover:shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-1 border border-yellow-200 group flex flex-col items-center text-center">
                                    <i class="fas fa-clipboard-list text-yellow-600 text-5xl mb-4 group-hover:text-yellow-700 transition-colors"></i>
                                    <h3 class="text-xl font-semibold text-yellow-800 mb-2 group-hover:text-yellow-900">Kelola Pesanan</h3>
                                    <p class="text-yellow-700 text-sm">Lihat dan perbarui status pesanan pelanggan.</p>
                                </a>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>