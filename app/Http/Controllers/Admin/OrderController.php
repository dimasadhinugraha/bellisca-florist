<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ShippingNotification;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('transaction_status', $request->status);
        }

        // Search by order_id or buyer name
        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('order_id', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('buyer_name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('buyer_email', 'LIKE', '%' . $request->search . '%');
            });
        }

        $orders = $query->paginate(20);

        // Statistics
        $totalOrders = Order::count();
        $successOrders = Order::whereIn('transaction_status', ['settlement', 'capture'])->count();
        $pendingOrders = Order::where('transaction_status', 'pending')->count();
        $needsConfirmation = Order::where('transaction_status', 'pending_confirmation')->count();
        $totalRevenue = Order::whereIn('transaction_status', ['settlement', 'capture'])->sum('gross_amount');

        return view('admin.orders', compact('orders', 'totalOrders', 'successOrders', 'pendingOrders', 'totalRevenue', 'needsConfirmation'));
    }

    public function show($id)
    {
        $order = Order::findOrFail($id);

        // Sync status if pending before showing details to admin
        if (in_array($order->transaction_status, ['pending', 'awaiting_payment'])) {
            $paymentController = new \App\Http\Controllers\PaymentController();
            $paymentController->syncPaymentStatus($order);
            // Refresh order model after sync
            $order->refresh();
        }

        return response()->json($order);
    }

    public function export(Request $request)
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\OrdersExport($request->status, $request->search),
            'orders_' . date('Ymd_His') . '.xlsx'
        );
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'order_status' => 'required|in:pending,processing,packed,shipped,delivered,cancelled',
            'courier' => 'nullable|string',
            'tracking_number' => 'nullable|string',
        ]);

        $order = Order::findOrFail($id);

        // Prevent updating if order is already delivered
        if ($order->order_status === 'delivered') {
            return redirect()->route('admin.orders')->with('error', 'Pesanan yang sudah selesai tidak dapat diubah lagi');
        }

        $updateData = [
            'order_status' => $validated['order_status']
        ];

        // If status is shipped, save tracking info and set shipped_at timestamp
        if ($validated['order_status'] === 'shipped') {
            if (!empty($validated['courier']) && !empty($validated['tracking_number'])) {
                $updateData['courier'] = $validated['courier'];
                $updateData['tracking_number'] = $validated['tracking_number'];
                $updateData['shipped_at'] = now();
            }
        }

        // If status is delivered, set delivered_at timestamp
        if ($validated['order_status'] === 'delivered') {
            $updateData['delivered_at'] = now();
        }

        // UPDATE ORDER FIRST before sending emails
        $order->update($updateData);

        // Refresh order to get updated data
        $order->refresh();

        // NOW send emails with updated data
        if ($validated['order_status'] === 'shipped' && !empty($order->courier) && !empty($order->tracking_number)) {
            try {
                Mail::to($order->buyer_email)->send(new ShippingNotification($order));
                \Log::info('Shipping notification sent to: ' . $order->buyer_email);
            } catch (\Exception $e) {
                \Log::error('Failed to send shipping notification: ' . $e->getMessage());
            }
        }

        // Send thank you email for delivered orders
        if ($validated['order_status'] === 'delivered') {
            try {
                Mail::to($order->buyer_email)->send(new \App\Mail\OrderDeliveredNotification($order));
                \Log::info('Order delivered notification sent to: ' . $order->buyer_email);
            } catch (\Exception $e) {
                \Log::error('Failed to send order delivered notification: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.orders')->with('success', 'Status pesanan berhasil diupdate');
    }

    /**
     * Confirm order with shipping cost and send payment link
     */
    public function confirmOrder(Request $request, $id)
    {
        $validated = $request->validate([
            'shipping_cost' => 'required|numeric|min:0',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $order = Order::findOrFail($id);

        // Check if order is in pending_confirmation status
        if ($order->transaction_status !== 'pending_confirmation') {
            return redirect()->route('admin.orders')->with('error', 'Order ini tidak bisa dikonfirmasi');
        }

        // Generate payment token
        $order->generatePaymentToken();

        $shippingCost = $validated['shipping_cost'];

        // Update order with shipping cost and update gross_amount
        $order->update([
            'gross_amount' => $order->gross_amount + $shippingCost,
            'shipping_cost' => $shippingCost,
            'admin_notes' => $validated['admin_notes'] ?? null,
            'transaction_status' => 'awaiting_payment',
            'confirmed_at' => now(),
            'payment_link_sent_at' => now(),
        ]);

        // Send payment link email
        try {
            Mail::to($order->buyer_email)->send(new \App\Mail\PaymentLinkNotification($order));
            \Log::info('Payment link sent to: ' . $order->buyer_email);

            return redirect()->route('admin.orders')->with('success', 'Order dikonfirmasi dan payment link telah dikirim ke customer');
        } catch (\Exception $e) {
            \Log::error('Failed to send payment link: ' . $e->getMessage());
            return redirect()->route('admin.orders')->with('warning', 'Order dikonfirmasi tapi gagal mengirim email. Payment link: ' . $order->payment_link);
        }
    }

    /**
     * Resend payment link to customer
     */
    public function resendPaymentLink($id)
    {
        $order = Order::findOrFail($id);

        if ($order->transaction_status !== 'awaiting_payment' || !$order->payment_token) {
            return redirect()->route('admin.orders')->with('error', 'Order ini tidak memiliki payment link');
        }

        try {
            Mail::to($order->buyer_email)->send(new \App\Mail\PaymentLinkNotification($order));
            $order->update(['payment_link_sent_at' => now()]);

            return redirect()->route('admin.orders')->with('success', 'Payment link berhasil dikirim ulang');
        } catch (\Exception $e) {
            \Log::error('Failed to resend payment link: ' . $e->getMessage());
            return redirect()->route('admin.orders')->with('error', 'Gagal mengirim payment link');
        }
    }
}
