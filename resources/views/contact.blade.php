<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4 animate__animated animate__fadeInDown">
            <i class="fas fa-headset text-blue-600 text-4xl"></i> {{-- Icon for Contact Us --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Kontak Kami') }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">Hubungi kami untuk pertanyaan atau bantuan.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen"> {{-- Consistent gradient background --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8 border border-gray-100 animate__animated animate__fadeInUp">
                <div class="p-6 text-gray-900">
                    {{-- Section: Hubungi Kami --}}
                    <section class="text-center py-8 mb-8 border-b pb-8 border-gray-200">
                        <h1 class="text-4xl md:text-5xl font-extrabold text-blue-800 mb-6 animate__animated animate__fadeInDown">
                            Hubungi Kami
                        </h1>
                        <p class="text-lg text-gray-700 max-w-3xl mx-auto leading-relaxed animate__animated animate__fadeInUp animate__delay-0-5s">
                            Punya pertanyaan, butuh penawaran, atau ingin berdiskusi tentang kebutuhan minuman Anda? Jangan ragu untuk menghubungi tim kami. Kami siap membantu!
                        </p>
                    </section>

                    {{-- Section: Informasi Kontak & Lokasi --}}
                    <section class="py-8 grid grid-cols-1 md:grid-cols-2 gap-12 items-start mb-8">
                        <div class="text-center md:text-left p-6 bg-blue-50 rounded-lg border border-blue-200 shadow-sm animate__animated animate__fadeInLeft">
                            <h2 class="text-3xl font-bold text-gray-800 mb-6">Informasi Kontak</h2>
                            <ul class="list-none p-0 mb-6 space-y-4 text-xl text-gray-700">
                                <li class="flex items-center justify-center md:justify-start">
                                    <i class="fas fa-map-marker-alt text-blue-600 mr-4 text-2xl"></i>
                                    <span>Jl. Marsekal Suryadrama, Kota Tangerang, Banten, Indonesia</span>
                                </li>
                                <li class="flex items-center justify-center md:justify-start">
                                    <i class="fas fa-phone-alt text-blue-600 mr-4 text-2xl"></i>
                                    <span>Telepon: <a href="tel:+6285946737548" class="text-blue-600 hover:underline">085946737548</a></span>
                                </li>
                                <li class="flex items-center justify-center md:justify-start">
                                    <i class="fas fa-envelope text-blue-600 mr-4 text-2xl"></i>
                                    <span>Email: <a href="mailto:info@agenminuman.com" class="text-blue-600 hover:underline">info@agenminuman.com</a></span>
                                </li>
                                <li class="flex items-center justify-center md:justify-start">
                                    <i class="fab fa-whatsapp text-green-600 mr-4 text-2xl"></i>
                                    <span>WhatsApp: <a href="https://wa.me/6285946737548" target="_blank" class="text-green-600 hover:underline">085946737548</a></span>
                                </li>
                            </ul>
                        </div>

                        <div class="text-center md:text-left p-6 bg-gray-50 rounded-lg border border-gray-200 shadow-sm animate__animated animate__fadeInRight">
                            <h2 class="text-3xl font-bold text-gray-800 mb-6">Lokasi Kami</h2>
                            {{-- Placeholder untuk peta. Anda bisa menggantinya dengan iframe Google Maps --}}
                            <div class="bg-gray-200 h-64 md:h-96 rounded-lg shadow-md flex items-center justify-center text-gray-500 text-lg overflow-hidden">
                                {{--<p>Area Peta Akan Tampil di Sini</p>
                                Contoh iframe Google Maps (ganti src dengan lokasi Anda):--}}
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.5768875501865!2d106.779435614769!3d-6.17511059552885!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f53e6d2b516f%3A0x4a9d8b7a7e1f4d9b!2sMonumen%20Nasional!5e0!3m2!1sen!2sid!4v1678901234567!5m2!1sen!2sid"
                                    width="100%"
                                    height="100%"
                                    style="border:0;"
                                    allowfullscreen=""
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    class="rounded-lg"
                                ></iframe>
                                
                            </div>
                        </div>
                    </section>

                    {{-- Section: Kirim Pesan kepada Kami (Formulir Kontak) --}}
                    <section class="py-8 text-center bg-blue-50 rounded-lg p-6 shadow-inner border border-blue-100 animate__animated animate__fadeInUp">
                        <h2 class="text-3xl font-bold text-gray-800 mb-4">Kirim Pesan kepada Kami</h2>
                        <p class="text-gray-600 mb-6">
                            Gunakan formulir di bawah ini untuk mengirimkan pesan langsung kepada kami.
                        </p>
                        <div class="max-w-lg mx-auto p-6 bg-white rounded-lg shadow-md border border-gray-100">
                            <form action="#" method="POST"> {{-- Ganti '#' dengan route untuk proses form --}}
                                @csrf
                                <div class="mb-4">
                                    <label for="name" class="block text-left text-gray-700 text-sm font-bold mb-2">Nama Lengkap:</label>
                                    <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500" placeholder="Nama Anda" required>
                                </div>
                                <div class="mb-4">
                                    <label for="email" class="block text-left text-gray-700 text-sm font-bold mb-2">Email:</label>
                                    <input type="email" id="email" name="email" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500" placeholder="email@contoh.com" required>
                                </div>
                                <div class="mb-6">
                                    <label for="message" class="block text-left text-gray-700 text-sm font-bold mb-2">Pesan Anda:</label>
                                    <textarea id="message" name="message" rows="5" class="shadow appearance-none border rounded w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500" placeholder="Tulis pesan Anda di sini..." required></textarea>
                                </div>
                                <div class="flex items-center justify-center">
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-full focus:outline-none focus:shadow-outline transition duration-300 transform hover:scale-105">
                                        Kirim Pesan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>
