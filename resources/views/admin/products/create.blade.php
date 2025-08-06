<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <i class="fas fa-cart-plus text-blue-600 text-4xl"></i> {{-- Icon for adding product --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Tambah Produk Baru') }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">Masukkan detail produk baru Anda ke dalam sistem.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen"> {{-- Consistent gradient background --}}
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            {{-- Success/Error Messages (Konsistensi, meskipun jarang muncul di halaman create) --}}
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
            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-6 shadow-md" role="alert">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 p-8">
                <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Nama Produk --}}
                        <div>
                            <x-input-label for="name" :value="__('Nama Produk')" class="mb-2 text-gray-700 text-base" />
                            <x-text-input id="name" class="block w-full px-4 py-2 text-lg rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Misal: Aqua Gelas" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        {{-- Harga --}}
                        <div>
                            <x-input-label for="price" :value="__('Harga (Rp)')" class="mb-2 text-gray-700 text-base" />
                            <x-text-input id="price" class="block w-full px-4 py-2 text-lg rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" type="number" name="price" :value="old('price')" required step="0.01" min="0" placeholder="Misal: 150000" />
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        {{-- Stok --}}
                        <div>
                            <x-input-label for="stock" :value="__('Stok')" class="mb-2 text-gray-700 text-base" />
                            <x-text-input id="stock" class="block w-full px-4 py-2 text-lg rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" type="number" name="stock" :value="old('stock')" required min="0" placeholder="Misal: 100" />
                            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mt-6">
                        <x-input-label for="description" :value="__('Deskripsi Produk')" class="mb-2 text-gray-700 text-base" />
                        <textarea id="description" name="description" rows="5" class="block w-full p-4 text-lg rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm placeholder-gray-400" placeholder="Jelaskan detail produk Anda.">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    {{-- Gambar Produk --}}
                    <div class="mt-6 border-t border-gray-200 pt-6">
                        <x-input-label for="image" :value="__('Gambar Produk')" class="mb-2 text-gray-700 text-base" />
                        <div class="mb-4">
                            <img id="image-preview" src="#" alt="Pratinjau Gambar" class="hidden h-32 w-32 object-cover rounded-lg shadow-md border border-gray-200">
                            <div id="image-placeholder" class="h-32 w-32 bg-gray-100 flex items-center justify-center rounded-lg text-gray-400 text-4xl shadow-md border border-gray-200">
                                <i class="fas fa-image"></i>
                            </div>
                        </div>
                        <input id="image" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" type="file" name="image" accept="image/*">
                        <p class="mt-2 text-sm text-gray-500">Format: JPG, PNG, GIF. Maks: 2MB.</p>
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex items-center justify-end mt-8 space-x-4 border-t border-gray-200 pt-6">
                        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-lg font-semibold text-gray-700 text-base shadow-sm hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <i class="fas fa-arrow-left mr-2"></i> {{ __('Batal') }}
                        </a>
                        <button type="submit" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-white text-base hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                            <i class="fas fa-plus-circle mr-2"></i> {{ __('Simpan Produk') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const imageInput = document.getElementById('image');
            const imagePreview = document.getElementById('image-preview');
            const imagePlaceholder = document.getElementById('image-placeholder');

            imageInput.addEventListener('change', function(event) {
                if (event.target.files && event.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        imagePreview.classList.remove('hidden');
                        imagePlaceholder.classList.add('hidden');
                    };
                    reader.readAsDataURL(event.target.files[0]);
                } else {
                    imagePreview.classList.add('hidden');
                    imagePreview.src = '#'; // Reset src
                    imagePlaceholder.classList.remove('hidden');
                }
            });
        </script>
    @endpush
    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>