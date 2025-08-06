<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <i class="fas fa-box-open text-blue-600 text-4xl"></i> {{-- Icon for products --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Edit Produk: ') }}<span class="text-blue-600">{{ $product->name }}</span>
                </h2>
                <p class="mt-1 text-lg text-gray-600">Perbarui informasi dan detail produk Anda.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen"> {{-- Consistent gradient background --}}
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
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
                <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Nama Produk --}}
                        <div>
                            <x-input-label for="name" :value="__('Nama Produk')" class="mb-2 text-gray-700 text-base" />
                            <x-text-input id="name" class="block w-full px-4 py-2 text-lg rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" type="text" name="name" :value="old('name', $product->name)" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        {{-- Harga --}}
                        <div>
                            <x-input-label for="price" :value="__('Harga (Rp)')" class="mb-2 text-gray-700 text-base" />
                            <x-text-input id="price" class="block w-full px-4 py-2 text-lg rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" type="number" name="price" :value="old('price', $product->price)" required step="0.01" min="0" />
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        {{-- Stok --}}
                        <div>
                            <x-input-label for="stock" :value="__('Stok')" class="mb-2 text-gray-700 text-base" />
                            <x-text-input id="stock" class="block w-full px-4 py-2 text-lg rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" type="number" name="stock" :value="old('stock', $product->stock)" required min="0" />
                            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                        </div>
                        {{-- Kategori (Contoh Tambahan) --}}
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mt-6">
                        <x-input-label for="description" :value="__('Deskripsi Produk')" class="mb-2 text-gray-700 text-base" />
                        <textarea id="description" name="description" rows="5" class="block w-full p-4 text-lg rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm placeholder-gray-400" placeholder="Jelaskan detail produk Anda...">{{ old('description', $product->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    {{-- Gambar Produk --}}
                    <div class="mt-6 border-t border-gray-200 pt-6">
                        <x-input-label for="image" :value="__('Gambar Produk')" class="mb-2 text-gray-700 text-base" />
                        <div class="flex items-start space-x-4 mb-4"> {{-- Changed to items-start for better vertical alignment with remove button --}}
                            @if ($product->image)
                                <div id="current-image-wrapper" class="relative">
                                    <img id="current-image-preview" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-24 w-24 object-cover rounded-lg shadow-md border border-gray-200">
                                    <button type="button" onclick="removeImage()" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 text-xs hover:bg-red-600 transition duration-150" aria-label="Hapus Gambar">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <input type="hidden" name="remove_image" id="remove_image_input" value="0"> {{-- Hidden input to mark for removal --}}
                                </div>
                            @else
                                <div id="current-image-placeholder" class="h-24 w-24 bg-gray-100 flex items-center justify-center rounded-lg text-gray-400 text-4xl shadow-md border border-gray-200">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                            <div id="new-image-preview-container" class="hidden">
                                <img id="new-image-preview" src="#" alt="Pratinjau Gambar Baru" class="h-24 w-24 object-cover rounded-lg shadow-md border border-gray-200">
                                <span class="text-sm text-gray-500 mt-2 block">Gambar baru akan digunakan.</span>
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
                            <i class="fas fa-save mr-2"></i> {{ __('Perbarui Produk') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const imageInput = document.getElementById('image');
            const currentImageWrapper = document.getElementById('current-image-wrapper'); // New wrapper for current image
            const currentImagePreview = document.getElementById('current-image-preview');
            const currentImagePlaceholder = document.getElementById('current-image-placeholder');
            const newImagePreviewContainer = document.getElementById('new-image-preview-container');
            const newImagePreview = document.getElementById('new-image-preview');
            const removeImageInput = document.getElementById('remove_image_input');

            imageInput.addEventListener('change', function(event) {
                if (event.target.files && event.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        newImagePreview.src = e.target.result;
                        newImagePreviewContainer.classList.remove('hidden');

                        if (currentImageWrapper) { // Check if wrapper exists
                            currentImageWrapper.classList.add('hidden'); // Sembunyikan gambar lama dan tombolnya
                        }
                        if (currentImagePlaceholder) {
                            currentImagePlaceholder.classList.add('hidden'); // Sembunyikan placeholder jika ada
                        }
                        removeImageInput.value = '0'; // Pastikan ini 0 jika ada gambar baru diupload
                    };
                    reader.readAsDataURL(event.target.files[0]);
                } else {
                    newImagePreviewContainer.classList.add('hidden');
                    if (currentImageWrapper) {
                        currentImageWrapper.classList.remove('hidden'); // Tampilkan kembali gambar lama jika tidak ada gambar baru
                    }
                    if (currentImagePlaceholder) {
                        currentImagePlaceholder.classList.remove('hidden'); // Tampilkan kembali placeholder
                    }
                    // Jika user memilih file lalu membatalkan, kita harus reset remove_image_input jika sebelumnya 1
                    // Namun, jika ada gambar sebelumnya, kita tidak ingin menghapusnya secara otomatis.
                    // Ini tergantung pada logika backend Anda. Jika Anda ingin menghapus gambar lama hanya saat tombol hapus diklik,
                    // maka jangan ubah removeImageInput di sini.
                    // Contoh: Jika user membatalkan pilihan file, dan sebelumnya ada gambar, biarkan removeImageInput tetap 0.
                    // Jika sebelumnya removeImageInput adalah 1 (sudah diklik hapus), dan user membatalkan pilihan file baru,
                    // maka gambar lama akan tetap dihapus. Ini mungkin tidak diinginkan.
                    // Solusi yang lebih robust: reset removeImageInput ke 0 hanya jika memang ada gambar lama.
                    if (currentImagePreview && currentImagePreview.src) { // Cek apakah ada gambar yang ditampilkan sebelumnya
                         removeImageInput.value = '0'; // Pastikan tidak menghapus gambar lama jika tidak ada upload baru
                    }
                }
            });

            function removeImage() {
                if (currentImageWrapper) {
                    currentImageWrapper.classList.add('hidden'); // Sembunyikan gambar yang ada
                }
                if (currentImagePlaceholder) {
                    currentImagePlaceholder.classList.remove('hidden'); // Tampilkan placeholder
                }
                newImagePreviewContainer.classList.add('hidden'); // Sembunyikan pratinjau gambar baru
                newImagePreview.src = '#'; // Bersihkan src pratinjau gambar baru
                imageInput.value = ''; // Hapus file yang dipilih dari input file
                removeImageInput.value = '1'; // Set hidden input to 1 to indicate image removal
            }
        </script>
    @endpush
    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>