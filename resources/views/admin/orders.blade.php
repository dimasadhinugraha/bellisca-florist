@extends('admin.layouts.app')

@section('title', 'Kelola Pesanan')
@section('page-title', 'Kelola Pesanan')

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg border border-gray-200 p-5 transition hover:border-gray-300">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Orders</span>
                <i class="fas fa-shopping-bag text-gray-300"></i>
            </div>
            <h3 class="text-2xl font-light text-gray-800 tracking-tight">{{ $totalOrders }}</h3>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-5 transition hover:border-gray-300">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Successful</span>
                <i class="fas fa-check-circle text-gray-300"></i>
            </div>
            <h3 class="text-2xl font-light text-green-600 tracking-tight">{{ $successOrders }}</h3>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-5 transition hover:border-gray-300">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pending Confirmation</span>
                <i class="fas fa-exclamation-circle text-orange-300"></i>
            </div>
            <h3 class="text-2xl font-light text-orange-600 tracking-tight">{{ $needsConfirmation }}</h3>
        </div>
        <div class="bg-white rounded-lg border border-accent/10 p-5 transition hover:border-accent/20 bg-accent/[0.02]">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-accent/60 uppercase tracking-wider">Total Revenue</span>
                <i class="fas fa-wallet text-accent/30"></i>
            </div>
            <h3 class="text-2xl font-light text-accent tracking-tight">Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </h3>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg border border-gray-200 p-1 mb-8">
        <form action="{{ route('admin.orders') }}" method="GET"
            class="flex flex-col sm:flex-row items-stretch sm:items-center">
            <div class="flex-1 relative border-b sm:border-b-0 sm:border-r border-gray-100">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 text-sm"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search Order ID, name, or email..."
                    class="w-full pl-11 pr-4 py-3 text-sm text-gray-600 bg-transparent focus:outline-none placeholder-gray-400">
            </div>

            <div class="flex-1 sm:max-w-[200px] border-b sm:border-b-0 sm:border-r border-gray-100">
                <select name="status"
                    class="w-full px-4 py-3 text-sm text-gray-600 bg-transparent focus:outline-none appearance-none cursor-pointer">
                    <option value="">All Statuses</option>
                    <option value="pending_confirmation" {{ request('status') == 'pending_confirmation' ? 'selected' : '' }}>
                        Pending Confirmation</option>
                    <option value="awaiting_payment" {{ request('status') == 'awaiting_payment' ? 'selected' : '' }}>Awaiting
                        Payment</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Payment</option>
                    <option value="settlement" {{ request('status') == 'settlement' ? 'selected' : '' }}>Success</option>
                    <option value="capture" {{ request('status') == 'capture' ? 'selected' : '' }}>Capture</option>
                    <option value="deny" {{ request('status') == 'deny' ? 'selected' : '' }}>Deny</option>
                    <option value="expire" {{ request('status') == 'expire' ? 'selected' : '' }}>Expire</option>
                    <option value="cancel" {{ request('status') == 'cancel' ? 'selected' : '' }}>Cancel</option>
                </select>
            </div>

            <div class="p-1 flex gap-1">
                <button type="submit"
                    class="bg-gray-800 text-white px-5 py-2 rounded text-xs font-semibold hover:bg-black transition">
                    Apply Filter
                </button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.orders') }}"
                        class="bg-gray-100 text-gray-500 px-5 py-2 rounded text-xs font-semibold hover:bg-gray-200 transition">
                        Reset
                    </a>
                @endif
                <a href="{{ route('admin.orders.export', request()->all()) }}"
                    class="bg-green-600 text-white px-5 py-2 rounded text-xs font-semibold hover:bg-green-700 transition flex items-center gap-2">
                    <i class="fas fa-file-excel"></i>
                    Export Excel
                </a>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 border-b border-gray-100">
                    <tr>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Order Details
                        </th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Customer</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest text-right">
                            Amount</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest text-center">
                            Payment</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest text-center">
                            Status</th>
                        <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest text-center">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50/50 transition duration-150">
                            <td class="py-5 px-6">
                                <span
                                    class="block text-sm font-medium text-gray-900 mb-0.5 tracking-tight uppercase">{{ $order->order_id }}</span>
                                <div class="flex items-center gap-2">
                                    <span
                                        class="text-[10px] text-gray-400 font-semibold">{{ $order->transaction_time->format('d M Y') }}</span>
                                    <span class="text-[10px] text-gray-300">•</span>
                                    <span
                                        class="text-[10px] text-gray-400 font-medium">{{ $order->transaction_time->format('H:i') }}</span>
                                </div>
                            </td>
                            <td class="py-5 px-6">
                                <span class="block text-sm font-medium text-gray-800">{{ $order->buyer_name }}</span>
                                <span class="block text-[11px] text-gray-400 font-medium">{{ $order->buyer_email }}</span>
                            </td>
                            <td class="py-5 px-6 text-right">
                                <span class="text-sm font-semibold text-gray-900 tracking-tight">Rp
                                    {{ number_format($order->gross_amount, 0, ',', '.') }}</span>
                            </td>
                            <td class="py-5 px-6">
                                <div class="flex justify-center">
                                    @php
                                        $paymentStatus = match ($order->transaction_status) {
                                            'settlement', 'capture' => ['label' => 'Paid', 'bg' => 'bg-green-50', 'text' => 'text-green-700', 'border' => 'border-green-100'],
                                            'pending' => ['label' => 'Pending', 'bg' => 'bg-yellow-50', 'text' => 'text-yellow-700', 'border' => 'border-yellow-100'],
                                            'pending_confirmation' => ['label' => 'Needs Confirm', 'bg' => 'bg-orange-50', 'text' => 'text-orange-700', 'border' => 'border-orange-100'],
                                            'awaiting_payment' => ['label' => 'Waiting Pay', 'bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-100'],
                                            default => ['label' => 'Failed', 'bg' => 'bg-red-50', 'text' => 'text-red-700', 'border' => 'border-red-100'],
                                        };
                                    @endphp
                                    <span
                                        class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider {{ $paymentStatus['bg'] }} {{ $paymentStatus['text'] }} rounded border {{ $paymentStatus['border'] }}">
                                        {{ $paymentStatus['label'] }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-5 px-6">
                                <div class="flex flex-col items-center gap-1.5">
                                    @php
                                        $orderStatuses = [
                                            'pending' => ['label' => 'Awaiting', 'dot' => 'bg-gray-400'],
                                            'processing' => ['label' => 'Processing', 'dot' => 'bg-blue-400'],
                                            'packed' => ['label' => 'Ready', 'dot' => 'bg-indigo-400'],
                                            'shipped' => ['label' => 'Shipped', 'dot' => 'bg-purple-400'],
                                            'delivered' => ['label' => 'Completed', 'dot' => 'bg-green-400'],
                                            'cancelled' => ['label' => 'Cancelled', 'dot' => 'bg-red-400'],
                                        ];
                                        $os = $orderStatuses[$order->order_status] ?? ['label' => $order->order_status, 'dot' => 'bg-gray-400'];
                                    @endphp
                                    <div class="flex items-center gap-2">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $os['dot'] }}"></span>
                                        <span
                                            class="text-[11px] font-semibold text-gray-600 uppercase tracking-wide">{{ $os['label'] }}</span>
                                    </div>
                                    @if($order->tracking_number)
                                        <span
                                            class="text-[10px] text-gray-400 font-mono italic">{{ $order->tracking_number }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-5 px-6">
                                <div class="flex items-center justify-center gap-1">
                                    <button onclick="viewOrder('{{ $order->order_id }}')"
                                        class="p-2 text-gray-400 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-all duration-200"
                                        title="View Details">
                                        <i class="fas fa-arrow-right text-xs"></i>
                                    </button>
                                    @if($order->transaction_status == 'pending_confirmation')
                                        <button onclick="confirmOrder('{{ $order->order_id }}')"
                                            class="p-2 text-orange-400 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-all duration-200"
                                            title="Confirm Order & Set Shipping">
                                            <i class="fas fa-check-circle text-xs"></i>
                                        </button>
                                    @endif
                                    @if($order->transaction_status == 'awaiting_payment')
                                        <form action="{{ route('admin.orders.resend', $order->order_id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="p-2 text-blue-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200"
                                                title="Resend Payment Link">
                                                <i class="fas fa-paper-plane text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                    @if(($order->transaction_status == 'settlement' || $order->transaction_status == 'capture') && $order->order_status != 'delivered')
                                        <button onclick="updateStatus('{{ $order->order_id }}', '{{ $order->order_status }}')"
                                            class="p-2 text-gray-400 hover:text-accent hover:bg-accent/5 rounded-lg transition-all duration-200"
                                            title="Update Status">
                                            <i class="fas fa-cog text-xs"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-20 text-center">
                                <div class="flex flex-col items-center justify-center opacity-20">
                                    <i class="fas fa-inbox text-4xl mb-4"></i>
                                    <p class="text-xs font-semibold uppercase tracking-widest">No orders found</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="px-6 py-4 bg-gray-50/30 border-t border-gray-100">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-widest">
                        Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }}
                    </span>
                    <div class="flex gap-1">
                        @if ($orders->onFirstPage())
                            <span
                                class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-gray-300 pointer-events-none">Prev</span>
                        @else
                            <a href="{{ $orders->previousPageUrl() }}"
                                class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-gray-600 hover:text-black hover:bg-gray-100 rounded-md transition">Prev</a>
                        @endif

                        @if ($orders->hasMorePages())
                            <a href="{{ $orders->nextPageUrl() }}"
                                class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-gray-600 hover:text-black hover:bg-gray-100 rounded-md transition">Next</a>
                        @else
                            <span
                                class="px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-gray-300 pointer-events-none">Next</span>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Order Detail Modal -->
    <div id="orderModal"
        class="hidden fixed inset-0 bg-gray-900/40 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-lg border border-gray-200 shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col">
            <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Order Details</h3>
                    <p id="modalOrderId" class="text-[10px] text-gray-400 font-mono mt-1 font-bold"></p>
                </div>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-900 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div id="orderDetail" class="p-8 overflow-y-auto custom-scrollbar">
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

    <!-- Update Status Modal -->
    <div id="statusModal"
        class="hidden fixed inset-0 bg-gray-900/40 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-lg border border-gray-200 shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Update Order Status</h3>
                <button onclick="closeStatusModal()" class="text-gray-400 hover:text-gray-900 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="statusForm" method="POST" class="p-8">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Status</label>
                    <select name="order_status" id="order_status" required onchange="toggleTrackingFields()"
                        class="w-full px-4 py-3 text-sm text-gray-700 border border-gray-200 rounded focus:border-gray-900 focus:ring-0 outline-none bg-gray-50/30 transition">
                        <option value="pending">Awaiting</option>
                        <option value="processing">Processing</option>
                        <option value="packed">Ready to Ship</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <!-- Tracking Info -->
                <div id="trackingFields" class="hidden space-y-6 mb-8 pt-4 border-t border-gray-100">
                    <div>
                        <label
                            class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Courier</label>
                        <select name="courier" id="courier"
                            class="w-full px-4 py-3 text-sm text-gray-700 border border-gray-200 rounded focus:border-gray-900 outline-none bg-gray-50/30">
                            <option value="">Select Carrier</option>
                            <option value="JNE">JNE</option>
                            <option value="J&T">J&T Express</option>
                            <option value="SiCepat">SiCepat</option>
                            <option value="Anteraja">AnterAja</option>
                            <option value="Grab">Grab Express</option>
                            <option value="Gojek">GoSend</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Airway Bill
                            (Resi)</label>
                        <input type="text" name="tracking_number" id="tracking_number" placeholder="Enter tracking number"
                            class="w-full px-4 py-3 text-sm text-gray-700 border border-gray-200 rounded focus:border-gray-900 outline-none bg-gray-50/30">
                    </div>
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                        class="flex-1 bg-gray-900 text-white py-3 rounded text-[10px] font-bold uppercase tracking-widest hover:bg-black transition">
                        Save Changes
                    </button>
                    <button type="button" onclick="closeStatusModal()"
                        class="px-6 bg-white text-gray-500 py-3 border border-gray-200 rounded text-[10px] font-bold uppercase tracking-widest hover:text-gray-900 hover:border-gray-400 transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Confirm Order Modal -->
    <div id="confirmOrderModal"
        class="hidden fixed inset-0 bg-gray-900/40 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
        <div class="bg-white rounded-lg border border-gray-200 shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Confirm Order</h3>
                    <p id="confirmOrderIdDisplay" class="text-[10px] text-gray-400 font-mono mt-1 font-bold"></p>
                </div>
                <button onclick="closeConfirmModal()" class="text-gray-400 hover:text-gray-900 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="confirmOrderForm" method="POST" class="p-8">
                @csrf
                <div class="mb-6">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Shipping Cost
                        (Rp)</label>
                    <input type="number" name="shipping_cost" id="shipping_cost" required min="0" placeholder="e.g. 15000"
                        class="w-full px-4 py-3 text-sm text-gray-700 border border-gray-200 rounded focus:border-gray-900 outline-none bg-gray-50/30 transition">
                    <p class="mt-2 text-[10px] text-gray-400 font-medium">Enter technical cost (Gojek/Grab) to be added to
                        order total.</p>
                </div>

                <div class="mb-8">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Admin Notes
                        (Optional)</label>
                    <textarea name="admin_notes" id="admin_notes" rows="3"
                        placeholder="Notes for customer or internal reference..."
                        class="w-full px-4 py-3 text-sm text-gray-700 border border-gray-200 rounded focus:border-gray-900 outline-none bg-gray-50/30 transition"></textarea>
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                        class="flex-1 bg-orange-500 text-white py-3 rounded text-[10px] font-bold uppercase tracking-widest hover:bg-orange-600 transition">
                        Confirm & Send Link
                    </button>
                    <button type="button" onclick="closeConfirmModal()"
                        class="px-6 bg-white text-gray-500 py-3 border border-gray-200 rounded text-[10px] font-bold uppercase tracking-widest hover:text-gray-900 hover:border-gray-400 transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            function viewOrder(id) {
                fetch(`/admin/orders/${id}`)
                    .then(response => response.json())
                    .then(order => {
                        document.getElementById('modalOrderId').innerText = order.order_id;

                        let sConf = {
                            'settlement': { label: 'Paid', bg: 'bg-green-50', text: 'text-green-700' },
                            'capture': { label: 'Paid', bg: 'bg-green-50', text: 'text-green-700' },
                            'pending': { label: 'Pending', bg: 'bg-yellow-50', text: 'text-yellow-700' },
                            'expire': { label: 'Expired', bg: 'bg-red-50', text: 'text-red-700' },
                            'cancel': { label: 'Cancelled', bg: 'bg-gray-50', text: 'text-gray-700' }
                        };
                        let s = sConf[order.transaction_status] || { label: order.transaction_status || 'Unknown', bg: 'bg-gray-50', text: 'text-gray-700' };
                        let stBadge = `<span class="px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider ${s.bg} ${s.text} rounded border border-current/10">${s.label}</span>`;

                        let itemsHtml = '';
                        let total = 0;
                        order.items.forEach(item => {
                            const subtotal = item.price * item.quantity;
                            total += subtotal;
                            itemsHtml += `
                                                                                        <tr class="border-b border-gray-50">
                                                                                            <td class="py-4 text-xs text-gray-700">
                                                                                                <div class="font-medium">${item.name}</div>
                                                                                                <div class="text-[10px] text-gray-400 font-mono mt-0.5">#${item.id}</div>
                                                                                            </td>
                                                                                            <td class="py-4 text-xs text-gray-600 text-center">${item.quantity}</td>
                                                                                            <td class="py-4 text-xs text-gray-900 text-right font-medium">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</td>
                                                                                            <td class="py-4 text-xs text-gray-900 text-right font-bold">Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}</td>
                                                                                        </tr>`;
                        });

                        document.getElementById('orderDetail').innerHTML = `
                                                                                    <div class="space-y-12">
                                                                                        <div class="grid grid-cols-2 gap-16">
                                                                                            <div class="space-y-4">
                                                                                                <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100 pb-2">Customer</h4>
                                                                                                <div class="space-y-1">
                                                                                                    <p class="text-sm font-semibold text-gray-900">${order.buyer_name}</p>
                                                                                                    <p class="text-xs text-gray-500">${order.buyer_email}</p>
                                                                                                    <p class="text-xs text-gray-500">${order.buyer_phone}</p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="space-y-4">
                                                                                                <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100 pb-2">Ship To</h4>
                                                                                                <div class="space-y-2">
                                                                                                    <p class="text-sm font-semibold text-gray-900">${order.recipient_name}</p>
                                                                                                    <p class="text-[11px] text-gray-500 leading-relaxed">${order.recipient_address}</p>
                                                                                                    <p class="text-xs text-gray-700 font-medium"><i class="fas fa-phone text-[9px] mr-1 opacity-40"></i> ${order.recipient_phone}</p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="space-y-4 text-right">
                                                                                             <div class="inline-flex flex-col items-right gap-1 pr-4 border-r-2 border-gray-100">
                                                                                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Order Created</span>
                                                                                                <span class="text-xs text-gray-700 font-semibold">${new Date(order.transaction_time).toLocaleString('id-ID')}</span>
                                                                                            </div>
                                                                                            <div class="inline-flex flex-col items-right gap-1 pl-4">
                                                                                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Payment Status</span>
                                                                                                <div>${stBadge}</div>
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="space-y-4">
                                                                                            <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100 pb-2">Line Items</h4>
                                                                                            <table class="w-full">
                                                                                                <thead>
                                                                                                    <tr>
                                                                                                        <th class="text-left text-[9px] font-bold text-gray-400 uppercase tracking-widest pb-4">Product</th>
                                                                                                        <th class="text-center text-[9px] font-bold text-gray-400 uppercase tracking-widest pb-4">Qty</th>
                                                                                                        <th class="text-right text-[9px] font-bold text-gray-400 uppercase tracking-widest pb-4">Price</th>
                                                                                                        <th class="text-right text-[9px] font-bold text-gray-400 uppercase tracking-widest pb-4">Subtotal</th>
                                                                                                    </tr>
                                                                                                </thead>
                                                                                                <tbody>${itemsHtml}</tbody>
                                                                                            </table>
                                                                                        </div>

                                                                                        <div class="flex justify-between items-start pt-8 border-t border-gray-100">
                                                                                            <div class="max-w-[45%] space-y-6">
                                                                                        <div>
                                                                                            <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Order Notes</h4>
                                                                                            <p class="text-xs text-gray-500 italic leading-relaxed bg-gray-50 p-4 rounded border border-gray-100">${order.order_notes || 'No special instructions.'}</p>
                                                                                        </div>
                                                                                        ${order.admin_notes ? `
                                                                                        <div>
                                                                                            <h4 class="text-[10px] font-bold text-blue-400 uppercase tracking-widest mb-3">Florist Notes</h4>
                                                                                            <p class="text-xs text-blue-500 italic leading-relaxed bg-blue-50 p-4 rounded border border-blue-100">${order.admin_notes}</p>
                                                                                        </div>
                                                                                        ` : ''}
                                                                                    </div>
                                                                                            <div class="text-right w-64 space-y-3">
                                                                                                <div class="flex justify-between text-[10px] text-gray-400 uppercase font-bold tracking-widest">
                                                                                                    <span>Subtotal</span>
                                                                                                    <span class="text-gray-900 font-bold">Rp ${new Intl.NumberFormat('id-ID').format(total)}</span>
                                                                                                </div>
                                                                                                <div class="flex justify-between text-lg font-bold text-gray-900 border-t border-gray-200 pt-3">
                                                                                                    <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400 self-center">Grand Total</span>
                                                                                                    <span class="tracking-tight">Rp ${new Intl.NumberFormat('id-ID').format(order.gross_amount)}</span>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                `;
                        document.getElementById('orderModal').classList.remove('hidden');
                    })
                    .catch(err => {
                        console.error(err);
                        alert('Error loading details.');
                    });
            }

            function closeModal() {
                document.getElementById('orderModal').classList.add('hidden');
            }

            let currentOrderData = null;

            function updateStatus(orderId, currentStatus) {
                fetch(`/admin/orders/${orderId}`)
                    .then(res => res.json())
                    .then(order => {
                        currentOrderData = order;
                        document.getElementById('statusForm').action = `/admin/orders/${orderId}/status`;
                        document.getElementById('order_status').value = currentStatus;

                        if (order.courier) document.getElementById('courier').value = order.courier;
                        if (order.tracking_number) document.getElementById('tracking_number').value = order.tracking_number;

                        toggleTrackingFields();
                        document.getElementById('statusModal').classList.remove('hidden');
                    })
                    .catch(err => {
                        console.error(err);
                        document.getElementById('statusForm').action = `/admin/orders/${orderId}/status`;
                        document.getElementById('order_status').value = currentStatus;
                        toggleTrackingFields();
                        document.getElementById('statusModal').classList.remove('hidden');
                    });
            }

            function closeStatusModal() {
                document.getElementById('statusModal').classList.add('hidden');
                document.getElementById('courier').value = '';
                document.getElementById('tracking_number').value = '';
                currentOrderData = null;
            }

            function toggleTrackingFields() {
                const status = document.getElementById('order_status').value;
                const fields = document.getElementById('trackingFields');
                if (status === 'shipped') {
                    fields.classList.remove('hidden');
                    document.getElementById('courier').required = true;
                    document.getElementById('tracking_number').required = true;
                } else {
                    fields.classList.add('hidden');
                    document.getElementById('courier').required = false;
                    document.getElementById('tracking_number').required = false;
                }
            }

            function confirmOrder(orderId) {
                document.getElementById('confirmOrderForm').action = `/admin/orders/${orderId}/confirm`;
                document.getElementById('confirmOrderIdDisplay').innerText = orderId;
                document.getElementById('confirmOrderModal').classList.remove('hidden');
            }

            function closeConfirmModal() {
                document.getElementById('confirmOrderModal').classList.add('hidden');
                document.getElementById('shipping_cost').value = '';
                document.getElementById('admin_notes').value = '';
            }
        </script>
    @endpush
@endsection