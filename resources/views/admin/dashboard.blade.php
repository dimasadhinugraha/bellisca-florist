@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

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
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Products</span>
                <i class="fas fa-box text-gray-300"></i>
            </div>
            <h3 class="text-2xl font-light text-gray-800 tracking-tight">{{ $totalProducts }}</h3>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-5 transition hover:border-gray-300">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Categories</span>
                <i class="fas fa-tags text-gray-300"></i>
            </div>
            <h3 class="text-2xl font-light text-gray-800 tracking-tight">{{ $totalCategories }}</h3>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Orders -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Recent Orders</h3>
                    <a href="{{ route('admin.orders') }}"
                        class="text-[10px] font-bold uppercase tracking-widest text-accent hover:text-accent-dark transition">
                        View All <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50/50 border-b border-gray-100">
                            <tr>
                                <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Order ID
                                </th>
                                <th class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest">Customer
                                </th>
                                <th
                                    class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest text-right">
                                    Amount</th>
                                <th
                                    class="py-4 px-6 text-xs font-semibold text-gray-400 uppercase tracking-widest text-center">
                                    Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($recentOrders as $order)
                                <tr class="hover:bg-gray-50/50 transition duration-150">
                                    <td class="py-5 px-6">
                                        <span
                                            class="block text-sm font-medium text-gray-900 tracking-tight uppercase">{{ $order->order_id }}</span>
                                    </td>
                                    <td class="py-5 px-6">
                                        <span class="block text-sm font-medium text-gray-800">{{ $order->buyer_name }}</span>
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
                                                    default => ['label' => 'Failed', 'bg' => 'bg-red-50', 'text' => 'text-red-700', 'border' => 'border-red-100'],
                                                };
                                            @endphp
                                            <span
                                                class="px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider {{ $paymentStatus['bg'] }} {{ $paymentStatus['text'] }} rounded border {{ $paymentStatus['border'] }}">
                                                {{ $paymentStatus['label'] }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-20 text-center">
                                        <div class="flex flex-col items-center justify-center opacity-20">
                                            <i class="fas fa-inbox text-4xl mb-4"></i>
                                            <p class="text-xs font-semibold uppercase tracking-widest">No orders yet</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Order Status & Top Products -->
        <div class="space-y-6">
            <!-- Order Status -->
            <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest mb-4 pb-3 border-b border-gray-100">
                    Order Status
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                            <span class="text-[11px] font-semibold text-gray-600 uppercase tracking-wide">Success</span>
                        </div>
                        <span class="text-sm font-bold text-green-600">{{ $ordersByStatus['settlement'] ?? 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-400"></span>
                            <span class="text-[11px] font-semibold text-gray-600 uppercase tracking-wide">Pending</span>
                        </div>
                        <span class="text-sm font-bold text-yellow-600">{{ $ordersByStatus['pending'] ?? 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                            <span class="text-[11px] font-semibold text-gray-600 uppercase tracking-wide">Failed</span>
                        </div>
                        <span class="text-sm font-bold text-red-600">
                            {{ ($ordersByStatus['deny'] ?? 0) + ($ordersByStatus['expire'] ?? 0) + ($ordersByStatus['cancel'] ?? 0) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Top Products -->
            <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest mb-4 pb-3 border-b border-gray-100">
                    Top Products
                </h3>
                <div class="space-y-3">
                    @forelse($topProducts as $product)
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs text-gray-700 truncate flex-1 font-medium">{{ $product['name'] }}</span>
                            <span
                                class="px-2 py-1 text-[10px] font-bold bg-accent/10 text-accent rounded border border-accent/20 whitespace-nowrap">{{ $product['total_sold'] }}
                                sold</span>
                        </div>
                    @empty
                        <div class="py-8 text-center">
                            <div class="flex flex-col items-center justify-center opacity-20">
                                <i class="fas fa-chart-bar text-2xl mb-2"></i>
                                <p class="text-[10px] font-semibold uppercase tracking-widest">No sales data</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection