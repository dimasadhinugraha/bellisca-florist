@extends('admin.layouts.app')

@section('title', 'Pesan Masuk')
@section('page-title', 'Pesan Masuk')

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg border border-gray-200 p-5 transition hover:border-gray-300">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Messages</span>
                <i class="fas fa-envelope text-gray-300"></i>
            </div>
            <h3 class="text-2xl font-light text-gray-800 tracking-tight">{{ $messages->count() }}</h3>
        </div>
        <div class="bg-white rounded-lg border border-red-200 p-5 transition hover:border-red-300 bg-red-50/30">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-red-400 uppercase tracking-wider">Unread</span>
                <i class="fas fa-envelope-open text-red-300"></i>
            </div>
            <h3 class="text-2xl font-light text-red-600 tracking-tight">{{ $unreadCount }}</h3>
        </div>
        <div class="bg-white rounded-lg border border-green-200 p-5 transition hover:border-green-300 bg-green-50/30">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-green-400 uppercase tracking-wider">Read</span>
                <i class="fas fa-check-circle text-green-300"></i>
            </div>
            <h3 class="text-2xl font-light text-green-600 tracking-tight">{{ $messages->count() - $unreadCount }}</h3>
        </div>
    </div>

    <!-- Messages Table -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 border-b border-gray-100">
                    <tr>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Date</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Sender</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Message</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest text-center">
                            Status</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest text-center">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($messages as $message)
                        <tr class="hover:bg-gray-50/50 transition duration-150 {{ !$message->is_read ? 'bg-blue-50/30' : '' }}">
                            <td class="py-5 px-6">
                                <span
                                    class="block text-sm font-medium text-gray-900 mb-0.5 tracking-tight">{{ $message->created_at->format('d M Y') }}</span>
                                <span
                                    class="text-[10px] text-gray-400 font-semibold">{{ $message->created_at->format('H:i') }}</span>
                            </td>
                            <td class="py-5 px-6">
                                <span class="block text-sm font-medium text-gray-800">{{ $message->name }}</span>
                                <span class="block text-[11px] text-gray-400 font-medium">{{ $message->email }}</span>
                            </td>
                            <td class="py-5 px-6">
                                <p class="text-sm text-gray-700 line-clamp-2 leading-relaxed">{{ $message->message }}</p>
                            </td>
                            <td class="py-5 px-6">
                                <div class="flex justify-center">
                                    @if($message->is_read)
                                        <span
                                            class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider bg-green-50 text-green-700 rounded border border-green-100">
                                            Read
                                        </span>
                                    @else
                                        <span
                                            class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider bg-red-50 text-red-700 rounded border border-red-100">
                                            New
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-5 px-6">
                                <div class="flex items-center justify-center gap-1">
                                    <button onclick="viewMessage({{ $message->id }})"
                                        class="p-2 text-gray-400 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-all duration-200"
                                        title="View Details">
                                        <i class="fas fa-eye text-xs"></i>
                                    </button>
                                    @if(!$message->is_read)
                                        <button onclick="markAsRead({{ $message->id }})"
                                            class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all duration-200"
                                            title="Mark as Read">
                                            <i class="fas fa-check text-xs"></i>
                                        </button>
                                    @endif
                                    <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST"
                                        class="inline" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all duration-200"
                                            title="Delete">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-20 text-center">
                                <div class="flex flex-col items-center justify-center opacity-20">
                                    <i class="fas fa-inbox text-4xl mb-4"></i>
                                    <p class="text-xs font-semibold uppercase tracking-widest">No messages yet</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- View Message Modal -->
    <div id="viewModal"
        class="hidden fixed inset-0 bg-gray-900/40 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-lg border border-gray-200 shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Message Details</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-900 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="messageContent" class="p-8">
                <!-- Content will be loaded here -->
            </div>
            <div class="px-8 py-4 bg-gray-50/50 border-t border-gray-100 flex justify-end">
                <button onclick="closeModal()"
                    class="text-[10px] font-bold uppercase tracking-widest text-gray-500 hover:text-gray-900 transition">
                    Close Window
                </button>
            </div>
        </div>
    </div>

    <script>
        function viewMessage(id) {
            fetch(`/admin/messages/${id}`)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const content = doc.querySelector('#messageDetail').innerHTML;

                    document.getElementById('messageContent').innerHTML = content;
                    document.getElementById('viewModal').classList.remove('hidden');

                    // Reload page to update unread count
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                });
        }

        function markAsRead(id) {
            fetch(`/admin/messages/${id}/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
                .then(() => location.reload());
        }

        function closeModal() {
            document.getElementById('viewModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('viewModal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
@endsection