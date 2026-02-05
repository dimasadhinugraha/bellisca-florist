@extends('admin.layouts.app')

@section('title', 'Admin Management')

@section('content')
    <div class="p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Admin Management</h1>
                <p class="text-sm text-gray-400 mt-1">Manage administrator accounts</p>
            </div>
            <button onclick="openAddModal()"
                class="bg-accent text-white px-5 py-2.5 rounded-lg text-sm font-semibold hover:bg-accent-dark transition flex items-center gap-2">
                <i class="fas fa-plus text-xs"></i>
                Add New Admin
            </button>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-100 rounded-lg flex items-center gap-3">
                <i class="fas fa-check-circle text-green-600"></i>
                <span class="text-sm text-green-700 font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-lg flex items-center gap-3">
                <i class="fas fa-exclamation-circle text-red-600"></i>
                <span class="text-sm text-red-700 font-medium">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Admins Table -->
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50 border-b border-gray-100">
                        <tr>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Username
                            </th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Full Name
                            </th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Email
                            </th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Created At
                            </th>
                            <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest text-center">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($admins as $admin)
                            <tr class="hover:bg-gray-50/50 transition duration-150">
                                <td class="py-5 px-6">
                                    <span
                                        class="block text-sm font-medium text-gray-900 tracking-tight">{{ $admin->username }}</span>
                                </td>
                                <td class="py-5 px-6">
                                    <span class="block text-sm font-medium text-gray-800">{{ $admin->nama_lengkap }}</span>
                                </td>
                                <td class="py-5 px-6">
                                    <span class="block text-sm text-gray-600">{{ $admin->email ?? '-' }}</span>
                                </td>
                                <td class="py-5 px-6">
                                    <span class="text-sm text-gray-600">{{ $admin->created_at->format('d M Y, H:i') }}</span>
                                </td>
                                <td class="py-5 px-6">
                                    <div class="flex justify-center gap-2">
                                        @if ($admin->username !== Auth::guard('admin')->user()->username)
                                            <form action="{{ route('admin.admins.destroy', $admin->username) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this admin account?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 rounded transition">
                                                    <i class="fas fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="px-3 py-1.5 text-xs font-semibold text-gray-400">(You)</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-20 text-center">
                                    <div class="flex flex-col items-center justify-center opacity-20">
                                        <i class="fas fa-users text-4xl mb-4"></i>
                                        <p class="text-xs font-semibold uppercase tracking-widest">No admins found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Admin Modal -->
    <div id="addModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full border border-gray-200">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 tracking-tight">Add New Admin</h3>
                <button onclick="closeAddModal()" class="text-gray-400 hover:text-gray-600 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form action="{{ route('admin.admins.store') }}" method="POST" class="p-6">
                @csrf

                <div class="mb-5">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Full
                        Name</label>
                    <input type="text" name="nama" required
                        class="w-full px-4 py-3 text-sm text-gray-700 border border-gray-200 rounded-lg focus:border-accent focus:ring-0 outline-none bg-gray-50/30 transition"
                        placeholder="Enter full name">
                    @error('nama')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Username</label>
                    <input type="text" name="username" required
                        class="w-full px-4 py-3 text-sm text-gray-700 border border-gray-200 rounded-lg focus:border-accent focus:ring-0 outline-none bg-gray-50/30 transition"
                        placeholder="Enter username">
                    @error('username')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Email</label>
                    <input type="email" name="email" required
                        class="w-full px-4 py-3 text-sm text-gray-700 border border-gray-200 rounded-lg focus:border-accent focus:ring-0 outline-none bg-gray-50/30 transition"
                        placeholder="Enter email address">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Password</label>
                    <div class="relative">
                        <input type="password" id="admin_password" name="password" required
                            class="w-full px-4 pr-12 py-3 text-sm text-gray-700 border border-gray-200 rounded-lg focus:border-accent focus:ring-0 outline-none bg-gray-50/30 transition"
                            placeholder="Minimum 8 characters">
                        <button type="button" onclick="toggleVisibility('admin_password', 'admin_eye')"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-accent transition">
                            <i id="admin_eye" class="fas fa-eye text-sm"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Confirm
                        Password</label>
                    <div class="relative">
                        <input type="password" id="admin_password_confirmation" name="password_confirmation" required
                            class="w-full px-4 pr-12 py-3 text-sm text-gray-700 border border-gray-200 rounded-lg focus:border-accent focus:ring-0 outline-none bg-gray-50/30 transition"
                            placeholder="Re-enter password">
                        <button type="button" onclick="toggleVisibility('admin_password_confirmation', 'admin_confirm_eye')"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-accent transition">
                            <i id="admin_confirm_eye" class="fas fa-eye text-sm"></i>
                        </button>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-accent text-white py-3 rounded-lg text-sm font-semibold hover:bg-accent-dark transition">
                        Create Admin
                    </button>
                    <button type="button" onclick="closeAddModal()"
                        class="px-6 bg-white text-gray-500 py-3 border border-gray-200 rounded-lg text-sm font-semibold hover:text-gray-900 hover:border-gray-400 transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.remove('hidden');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }

        function toggleVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Close modal on escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeAddModal();
            }
        });

        // Close modal on backdrop click
        document.getElementById('addModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeAddModal();
            }
        });
    </script>
@endsection