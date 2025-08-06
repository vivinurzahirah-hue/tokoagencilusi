<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <i class="fas fa-shopping-cart text-blue-600 text-4xl"></i> {{-- Icon for managing orders --}}
            <div>
                <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                    {{ __('Kelola Pesanan') }}
                </h2>
                <p class="mt-1 text-lg text-gray-600">Pantau dan kelola semua pesanan pelanggan Anda.</p>
            </div>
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

            @if ($orders->isEmpty())
                <div class="text-center py-20 bg-white rounded-2xl shadow-xl border border-gray-100">
                    <p class="text-3xl text-gray-600 font-semibold mb-4">
                        <i class="fas fa-box-open text-6xl mb-4 text-gray-400"></i><br>
                        Belum Ada Pesanan Masuk
                    </p>
                    <p class="text-gray-500 text-lg mb-6">Semua pesanan akan muncul di sini.</p>
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-white text-lg hover:bg-blue-700 transition ease-in-out duration-150 shadow-md">
                        <i class="fas fa-tachometer-alt mr-2"></i> Kembali ke Dashboard Admin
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
                                            ID Pesanan
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Pelanggan
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Total
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Metode Pembayaran
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tanggal Pesan
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($orders as $order)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                #{{ $order->id }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $order->customer_name ?? $order->user->name ?? 'Pengguna Dihapus' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    $statusClass = [
                                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                                        'processing' => 'bg-blue-100 text-blue-800',
                                                        'completed' => 'bg-green-100 text-green-800',
                                                        'cancelled' => 'bg-red-100 text-red-800',
                                                        'waiting_payment_confirmation' => 'bg-purple-100 text-purple-800',
                                                        'payment_submitted' => 'bg-orange-100 text-orange-800',
                                                    ][$order->status] ?? 'bg-gray-100 text-gray-800';
                                                    $statusText = ucfirst(str_replace('_', ' ', $order->status));
                                                @endphp
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                                    {{ $statusText }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                                {{ ucfirst($order->payment_method) }}
                                                {{-- Tidak menampilkan link atau info bukti pembayaran di sini untuk menjaga keselarasan --}}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $order->created_at->format('d M Y H:i') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                                <div class="flex items-center justify-center space-x-2">
                                                    {{-- Tombol Lihat Detail Pesanan --}}
                                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                                    class="inline-flex items-center px-3 py-1 bg-blue-500 text-white rounded-md
                                                            hover:bg-blue-600 transition duration-150 ease-in-out shadow-sm
                                                            transform hover:scale-105"
                                                    title="Lihat Detail Pesanan">
                                                        <i class="fas fa-eye mr-1"></i> Lihat
                                                    </a>
                                                    {{-- Tombol Batalkan Pesanan (Hanya tampilkan jika status memungkinkan) --}}
                                                    @if ($order->status !== 'completed' && $order->status !== 'cancelled' && $order->status !== 'shipped')
                                                        <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="inline-block"
                                                            onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan #{{ $order->id }}?');">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="submit"
                                                                    class="inline-flex items-center px-3 py-1 bg-yellow-500 text-white rounded-md
                                                                        hover:bg-yellow-600 transition duration-150 ease-in-out shadow-sm
                                                                        transform hover:scale-105"
                                                                    title="Batalkan Pesanan">
                                                                <i class="fas fa-times-circle mr-1"></i> Batalkan
                                                            </button>
                                                        </form>
                                                    @endif

                                                    {{-- Tombol Hapus Pesanan --}}
                                                    <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="inline-block"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesanan #{{ $order->id }}? Aksi ini tidak dapat dibatalkan.');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="inline-flex items-center px-3 py-1 bg-red-600 text-white rounded-md
                                                                    hover:bg-red-700 transition duration-150 ease-in-out shadow-sm
                                                                    transform hover:scale-105"
                                                                title="Hapus Pesanan">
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

    {{-- Modal Konfirmasi (Sama seperti yang Anda berikan, tidak perlu diubah) --}}
    <div id="confirmationModal" class="fixed inset-0 bg-gray-600 bg-opacity-75 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-sm mx-auto">
            <h3 class="text-lg font-bold text-gray-900 mb-4" id="modalTitle"></h3>
            <p class="text-gray-700 mb-6" id="modalMessage"></p>
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 transition duration-150">Batal</button>
                <form id="modalForm" method="POST" class="inline-block">
                    @csrf
                    <div id="methodFieldContainer"></div> {{-- Container untuk input _method --}}
                    <button type="submit" id="modalConfirmButton" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-150"></button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let currentOrderId = null;
            let currentAction = null;

            function openModal(orderId, action) {
                currentOrderId = orderId;
                currentAction = action;
                const modal = document.getElementById('confirmationModal');
                const modalTitle = document.getElementById('modalTitle');
                const modalMessage = document.getElementById('modalMessage');
                const modalConfirmButton = document.getElementById('modalConfirmButton');
                const modalForm = document.getElementById('modalForm');
                const methodFieldContainer = document.getElementById('methodFieldContainer');

                // Bersihkan dulu container method field
                methodFieldContainer.innerHTML = '';

                // Atur method dasar form ke POST (karena kita akan spoofing)
                modalForm.method = 'POST';

                let confirmBtnClass = 'bg-blue-600 hover:bg-blue-700'; // Default class
                let methodInput = null;

                if (action === 'confirm_payment') {
                    modalTitle.textContent = 'Konfirmasi Pembayaran';
                    modalMessage.textContent = `Apakah Anda yakin ingin mengonfirmasi pembayaran untuk Pesanan #${orderId}?`;
                    modalConfirmButton.textContent = 'Konfirmasi';
                    confirmBtnClass = 'bg-green-600 hover:bg-green-700';
                    modalForm.action = `{{ url('admin/orders') }}/${orderId}/confirm-payment`;

                    methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'POST'; // Sesuai dengan rute POST Anda untuk confirm-payment

                } else if (action === 'cancel_order') {
                    modalTitle.textContent = 'Batalkan Pesanan';
                    modalMessage.textContent = `Apakah Anda yakin ingin membatalkan Pesanan #${orderId}? Aksi ini akan mengubah status pesanan menjadi 'Dibatalkan'.`;
                    modalConfirmButton.textContent = 'Batalkan';
                    confirmBtnClass = 'bg-red-600 hover:bg-red-700';
                    modalForm.action = `{{ url('admin/orders') }}/${orderId}/cancel`;

                    methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'PUT'; // Sesuai dengan rute PUT Anda untuk cancel

                } else if (action === 'delete_order') { // Aksi baru untuk menghapus
                    modalTitle.textContent = 'Hapus Pesanan';
                    modalMessage.textContent = `Apakah Anda yakin ingin menghapus Pesanan #${orderId} secara permanen? Aksi ini tidak dapat dibatalkan.`;
                    modalConfirmButton.textContent = 'Hapus Permanen';
                    confirmBtnClass = 'bg-gray-500 hover:bg-gray-700'; // Warna abu-abu untuk delete
                    modalForm.action = `{{ url('admin/orders') }}/${orderId}`; // Rute destroy dari Route::resource

                    methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE'; // Mengirim sebagai DELETE
                }

                if (methodInput) {
                    methodFieldContainer.appendChild(methodInput);
                }

                modalConfirmButton.className = `px-4 py-2 text-white rounded-md transition duration-150 ${confirmBtnClass}`; // Terapkan kelas dinamis

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                const modal = document.getElementById('confirmationModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                currentOrderId = null;
                currentAction = null;
            }

            // Fungsi helper untuk memanggil openModal dengan aksi spesifik
            function confirmPayment(orderId) {
                openModal(orderId, 'confirm_payment');
            }

            function cancelOrder(orderId) {
                openModal(orderId, 'cancel_order');
            }

            // Fungsi baru untuk menghapus pesanan
            function deleteOrder(orderId) {
                openModal(orderId, 'delete_order');
            }
        </script>
    @endpush

    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>