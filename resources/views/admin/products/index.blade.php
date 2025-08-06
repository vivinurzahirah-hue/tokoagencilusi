<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <i class="fas fa-boxes text-blue-600 text-4xl"></i> {{-- Icon for products --}}
                <div>
                    <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                        {{ __('Kelola Produk') }}
                    </h2>
                    <p class="mt-1 text-lg text-gray-600">Lihat, tambah, edit, dan hapus produk Anda.</p>
                </div>
            </div>
            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-white text-lg hover:bg-blue-700 transition ease-in-out duration-150 shadow-md">
                <i class="fas fa-plus-circle mr-2"></i> {{ __('Tambah Produk Baru') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen"> {{-- Consistent gradient background --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Success/Error Messages --}}
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 shadow-md flex items-center space-x-3" role="alert">
                    <i class="fas fa-check-circle text-2xl"></i>
                    <span class="block sm:inline font-medium">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 shadow-md flex items-center space-x-3" role="alert">
                    <i class="fas fa-exclamation-triangle text-2xl"></i>
                    <span class="block sm:inline font-medium">{{ session('error') }}</span>
                </div>
            @endif

            @if ($products->isEmpty())
                <div class="text-center py-20 bg-white rounded-2xl shadow-xl border border-gray-100">
                    <p class="text-3xl text-gray-600 font-semibold mb-4">
                        <i class="fas fa-box-open text-6xl mb-4 text-gray-400"></i><br>
                        Belum Ada Produk Terdaftar
                    </p>
                    <p class="text-gray-500 text-lg mb-6">Tambahkan produk pertama Anda untuk mulai menjual.</p>
                    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-white text-lg hover:bg-blue-700 transition ease-in-out duration-150 shadow-md">
                        <i class="fas fa-plus-circle mr-2"></i> Tambah Produk Baru
                    </a>
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                    <div class="p-6 text-gray-900">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            ID
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Gambar
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Nama Produk
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Harga
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Stok
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($products as $product)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $product->id }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                @if ($product->image)
                                                    {{-- Pastikan jalur storage Anda benar, 'storage/' harus mengarah ke public/storage --}}
                                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-12 w-12 object-cover rounded-lg shadow-sm">
                                                @else
                                                    <div class="h-12 w-12 bg-gray-200 flex items-center justify-center rounded-lg text-gray-400 text-xs">
                                                        <i class="fas fa-image text-xl"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $product->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                Rp{{ number_format($product->price) }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $product->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $product->stock }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                                <div class="flex items-right justify-right space-x-2">
                                                    {{-- Tombol Lihat Detail Produk --}}
                                                    <a href="{{ route('admin.products.show', $product->id) }}"
                                                    class="inline-flex items-center px-3 py-1 bg-blue-500 text-white rounded-md
                                                            hover:bg-blue-600 transition duration-150 ease-in-out shadow-sm
                                                            transform hover:scale-105"
                                                    title="Lihat Detail Produk">
                                                        <i class="fas fa-eye mr-1"></i> Lihat
                                                    </a>
                                                    {{-- Tombol Edit Produk --}}
                                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                                    class="inline-flex items-center px-3 py-1 bg-indigo-500 text-white rounded-md
                                                            hover:bg-indigo-600 transition duration-150 ease-in-out shadow-sm
                                                            transform hover:scale-105"
                                                    title="Edit Produk">
                                                        <i class="fas fa-edit mr-1"></i> Edit
                                                    </a>
                                                    {{-- Tombol Hapus Produk --}}
                                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline-block"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini? Aksi ini tidak dapat dibatalkan.');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="inline-flex items-center px-3 py-1 bg-red-600 text-white rounded-md
                                                                    hover:bg-red-700 transition duration-150 ease-in-out shadow-sm
                                                                    transform hover:scale-105"
                                                                title="Hapus Produk">
                                                            <i class="fas fa-trash-alt mr-1"></i> Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Konfirmasi Delete --}}
    <div id="deleteConfirmationModal" class="fixed inset-0 bg-gray-600 bg-opacity-75 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-sm mx-auto">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Konfirmasi Hapus Produk</h3>
            <p class="text-gray-700 mb-6">Apakah Anda yakin ingin menghapus produk ini? Aksi ini tidak dapat dibatalkan.</p>
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 transition duration-150">Batal</button>
                <form id="deleteProductForm" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-150">Hapus</button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function deleteProduct(productId) {
                const modal = document.getElementById('deleteConfirmationModal');
                const form = document.getElementById('deleteProductForm');
                form.action = `/admin/products/${productId}`; // Pastikan rute ini ada di web.php

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeDeleteModal() {
                const modal = document.getElementById('deleteConfirmationModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        </script>
    @endpush
    
    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>