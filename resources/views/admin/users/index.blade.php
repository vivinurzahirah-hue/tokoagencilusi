<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <i class="fas fa-users-cog text-blue-600 text-4xl"></i>
                <div>
                    <h2 class="font-bold text-4xl text-gray-800 leading-tight tracking-tight">
                        {{ __('Kelola Pengguna') }}
                    </h2>
                    <p class="mt-1 text-lg text-gray-600">Atur peran dan akses pengguna di sistem Anda.</p>
                </div>
            </div>
            {{-- Optional: Add a button for creating new users if applicable --}}
            {{-- <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-white text-base hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                <i class="fas fa-user-plus mr-2"></i> Tambah Pengguna Baru
            </a> --}}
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

            @if ($users->isEmpty())
                <div class="text-center py-20 bg-white rounded-2xl shadow-xl border border-gray-100">
                    <p class="text-3xl text-gray-600 font-semibold mb-4">
                        <i class="fas fa-user-slash text-6xl mb-4 text-gray-400"></i><br>
                        Belum Ada Pengguna Terdaftar
                    </p>
                    <p class="text-gray-500 text-lg mb-6">Pengguna yang mendaftar akan muncul di sini.</p>
                    {{-- Opsional: Tombol untuk kembali ke dashboard admin --}}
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
                                            Nama
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Email
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Role
                                        </th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Terdaftar Sejak
                                        </th>
                                        <th scope="col" class="relative px-6 py-3">
                                            <span class="sr-only">Aksi</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($users as $user)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $user->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $user->email }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @php
                                                    // Asumsi Anda menggunakan kolom 'is_admin' (boolean)
                                                    $roleClass = $user->is_admin ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800';
                                                    $roleText = $user->is_admin ? 'Admin' : 'Pengguna';
                                                    // Jika Anda menggunakan kolom 'role' (string, misal 'admin', 'user')
                                                    // $roleClass = ($user->role === 'admin') ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800';
                                                    // $roleText = ucfirst($user->role);
                                                @endphp
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $roleClass }}">
                                                    {{ $roleText }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $user->created_at->format('d M Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                @if (Auth::user()->id !== $user->id) {{-- Tidak bisa mengubah role sendiri --}}
                                                    <button type="button" onclick="toggleAdminStatus({{ $user->id }}, {{ $user->is_admin ? 'true' : 'false' }})" {{-- Pass actual boolean status --}}
                                                            class="{{ $user->is_admin ? 'text-red-600 hover:text-red-900' : 'text-green-600 hover:text-green-900' }} mr-2 p-2 rounded-md hover:bg-gray-100 transition-colors duration-150">
                                                        <i class="fas {{ $user->is_admin ? 'fa-user-times' : 'fa-user-plus' }}"></i>
                                                        <span class="hidden sm:inline">{{ $user->is_admin ? 'Hapus Admin' : 'Jadikan Admin' }}</span>
                                                    </button>
                                                    <button type="button" onclick="deleteUser({{ $user->id }})" class="text-red-600 hover:text-red-900 p-2 rounded-md hover:bg-gray-100 transition-colors duration-150">
                                                        <i class="fas fa-trash-alt"></i> <span class="hidden sm:inline">Hapus</span>
                                                    </button>
                                                @else
                                                    <span class="text-gray-500 italic">Tidak dapat mengelola diri sendiri</span>
                                                @endif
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

    {{-- Modal Konfirmasi --}}
    <div id="confirmationModal" class="fixed inset-0 bg-gray-600 bg-opacity-75 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-sm mx-auto">
            <h3 class="text-lg font-bold text-gray-900 mb-4" id="modalTitle"></h3>
            <p class="text-gray-700 mb-6" id="modalMessage"></p>
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 transition duration-150">Batal</button>
                <form id="modalForm" method="POST" class="inline-block">
                    {{-- CSRF dan Method akan ditambahkan via JS --}}
                    <button type="submit" id="modalConfirmButton" class="px-4 py-2 rounded-md transition duration-150"></button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        let currentUserId = null;
        let currentAction = null;

        function openModal(userId, action, isAdmin = null) {
            currentUserId = userId;
            currentAction = action;
            const modal = document.getElementById('confirmationModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalMessage = document.getElementById('modalMessage');
            const modalConfirmButton = document.getElementById('modalConfirmButton');
            const modalForm = document.getElementById('modalForm');

            // Clear previous method and CSRF inputs
            modalForm.innerHTML = ''; // Clear all content inside the form

            // Add CSRF token
            const csrfTokenInput = document.createElement('input');
            csrfTokenInput.type = 'hidden';
            csrfTokenInput.name = '_token';
            csrfTokenInput.value = '{{ csrf_token() }}';
            modalForm.appendChild(csrfTokenInput);

            // Add method field
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            modalForm.appendChild(methodInput);

            if (action === 'toggle_admin') {
                const newStatus = isAdmin ? 'menghapus' : 'menjadikan';
                const newRole = isAdmin ? 'Pengguna Biasa' : 'Admin';
                modalTitle.textContent = `Konfirmasi Perubahan Role`;
                modalMessage.textContent = `Apakah Anda yakin ingin ${newStatus} pengguna ini sebagai ${newRole}?`;
                modalConfirmButton.textContent = 'Konfirmasi';
                modalConfirmButton.classList.remove('bg-red-600', 'hover:bg-red-700');
                modalConfirmButton.classList.add('bg-blue-600', 'hover:bg-blue-700');
                modalForm.action = `/admin/users/${userId}/toggle-admin`;
                methodInput.value = 'PUT'; // Set method to PUT
            } else if (action === 'delete_user') {
                modalTitle.textContent = 'Hapus Pengguna';
                modalMessage.textContent = `Apakah Anda yakin ingin menghapus pengguna ini? Aksi ini tidak dapat dibatalkan.`;
                modalConfirmButton.textContent = 'Hapus';
                modalConfirmButton.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                modalConfirmButton.classList.add('bg-red-600', 'hover:bg-red-700');
                modalForm.action = `/admin/users/${userId}`;
                methodInput.value = 'DELETE'; // Set method to DELETE
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('confirmationModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            currentUserId = null;
            currentAction = null;
        }

        function toggleAdminStatus(userId, isAdmin) {
            openModal(userId, 'toggle_admin', isAdmin);
        }

        function deleteUser(userId) {
            openModal(userId, 'delete_user');
        }
    </script>
    @endpush
    @push('styles')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @endpush
</x-app-layout>