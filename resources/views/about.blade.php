<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4 animate__animated animate__fadeInDown">
            <i class="fas fa-info-circle text-blue-600 text-4xl"></i> {{-- Icon for About Us --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Tentang Kami') }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">Pelajari lebih lanjut tentang perjalanan dan komitmen kami.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-blue-50 to-gray-100 min-h-screen"> {{-- Consistent gradient background --}}
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8 border border-gray-100 animate__animated animate__fadeInUp">
                <div class="p-6 text-gray-900">
                    {{-- Section: Tentang Agen Minuman Kami --}}
                    <section class="text-center py-8 mb-8 border-b pb-8 border-gray-200">
                        <h1 class="text-4xl md:text-5xl font-extrabold text-blue-800 mb-6 animate__animated animate__fadeInDown">
                            Tentang Agen Minuman Kami
                        </h1>
                        <p class="text-lg text-gray-700 max-w-3xl mx-auto leading-relaxed animate__animated animate__fadeInUp animate__delay-0-5s">
                            Kami adalah agen distributor minuman terkemuka yang berdedikasi untuk menyediakan berbagai pilihan minuman berkualitas tinggi kepada pelanggan kami. Dengan pengalaman bertahun-tahun di industri ini, kami bangga menjadi mitra terpercaya bagi bisnis dan individu yang mencari pasokan minuman terbaik.
                        </p>
                    </section>

                    {{-- Section: Misi & Visi --}}
                    <section class="py-8 grid-center grid-cols-1 md:grid-cols-2 gap-8 items-center mb-8">
                        <div class="text-center md:text-center p-6 bg-blue-50 rounded-lg border border-blue-200 shadow-sm animate__animated animate__fadeInCenter">
                            <h2 class="text-3xl font-bold text-gray-800 mb-4">Misi Kami</h2>
                            <p class="text-gray-600 mb-4 leading-relaxed">
                                Menyediakan minuman berkualitas terbaik dengan harga yang kompetitif, serta memastikan pengiriman yang cepat dan layanan pelanggan yang prima. Kami berkomitmen untuk membangun hubungan jangka panjang dengan setiap mitra kami.
                            </p>
                            <h2 class="text-3xl font-bold text-gray-800 mb-4 mt-6">Visi Kami</h2>
                            <p class="text-gray-600 leading-relaxed">
                                Menjadi agen distributor minuman terkemuka dan terpercaya di Indonesia, dikenal karena integritas, keunggulan produk, dan kepuasan pelanggan yang tak tertandingi.
                            </p>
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
