<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use App\Models\Order;
use App\Mail\PaymentSuccess;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    public function createTransaction(Request $request)
    {
        $request->validate([
            'buyer_name' => 'required|string',
            'buyer_phone' => 'required|string',
            'buyer_email' => 'required|email',
            'recipient_name' => 'required|string',
            'recipient_phone' => 'required|string',
            'recipient_address' => 'required|string',
            'cart' => 'required|array',
            'total_amount' => 'required|numeric'
        ]);

        // Generate unique order ID and tracking token
        $orderId = 'ORDER-' . time() . '-' . strtoupper(\Illuminate\Support\Str::random(12));
        $trackingToken = \Illuminate\Support\Str::random(32);

        // Prepare items for database
        $items = [];
        foreach ($request->cart as $item) {
            $items[] = [
                'id' => $item['id'],
                'name' => $item['nama'],
                'price' => $item['harga'],
                'quantity' => $item['quantity']
            ];
        }

        try {
            // Create order with pending_confirmation status (no payment yet)
            $order = Order::create([
                'order_id' => $orderId,
                'tracking_token' => $trackingToken,
                'transaction_id' => null,
                'payment_type' => null,
                'gross_amount' => $request->total_amount,
                'shipping_cost' => null, // Will be added by admin
                'transaction_status' => 'pending_confirmation', // Waiting for admin confirmation
                'order_status' => 'pending',
                'transaction_time' => now(),
                'buyer_name' => $request->buyer_name,
                'buyer_email' => $request->buyer_email,
                'buyer_phone' => $request->buyer_phone,
                'recipient_name' => $request->recipient_name,
                'recipient_phone' => $request->recipient_phone,
                'recipient_address' => $request->recipient_address,
                'items' => $items,
                'order_notes' => $request->order_notes ?? null
            ]);

            return response()->json([
                'success' => true,
                'order_id' => $orderId,
                'tracking_token' => $trackingToken,
                'message' => 'Order created successfully. You will receive a payment link via email once we confirm the shipping cost.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Show payment page via unique token
     */
    public function paymentPage($token)
    {
        $order = Order::where('payment_token', $token)->firstOrFail();

        // Check if order is ready for payment
        if ($order->transaction_status !== 'awaiting_payment') {
            return redirect()->route('home')->with('error', 'This payment link is not valid or has already been used.');
        }

        return view('payment-page', compact('order'));
    }

    /**
     * Client-side confirmation after Snap payment
     * Useful for localhost or immediate update
     */
    public function confirmPayment(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|string',
            'transaction_id' => 'required|string',
        ]);

        $order = Order::where('order_id', $validated['order_id'])->firstOrFail();

        // Save transaction_id if not already saved
        if (!$order->transaction_id) {
            $order->update(['transaction_id' => $validated['transaction_id']]);
        }

        // Trigger sync
        $this->syncPaymentStatus($order);

        return response()->json([
            'success' => true,
            'status' => $order->transaction_status
        ]);
    }

    /**
     * Process payment for confirmed order
     */
    public function processPayment(Request $request, $token)
    {
        $order = Order::where('payment_token', $token)->firstOrFail();

        // Verify order is awaiting payment
        // Allow payment if status is awaiting_payment OR already pending (retry)
        if (!in_array($order->transaction_status, ['awaiting_payment', 'pending'])) {
            return response()->json([
                'success' => false,
                'message' => 'This order is not available for payment'
            ], 400);
        }

        // Prepare transaction details with shipping cost included
        $totalAmount = (int) $order->gross_amount;
        // Use a suffix for Midtrans order_id to allow retries with the same internal order_id
        // Format: ID-TIMESTAMP (e.g., ORDER-123-1710203040)
        $midtransOrderId = $order->order_id . '-' . time();

        $transactionDetails = [
            'order_id' => $midtransOrderId,
            'gross_amount' => $totalAmount,
        ];

        // Prepare item details
        $itemDetails = [];
        foreach ($order->items as $item) {
            $itemDetails[] = [
                'id' => $item['id'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'name' => $item['name']
            ];
        }

        // Add shipping as separate item
        if ($order->shipping_cost > 0) {
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => $order->shipping_cost,
                'quantity' => 1,
                'name' => 'Shipping Cost (Gojek)'
            ];
        }

        // Customer details
        $customerDetails = [
            'first_name' => $order->buyer_name,
            'email' => $order->buyer_email,
            'phone' => $order->buyer_phone,
            'shipping_address' => [
                'first_name' => $order->recipient_name,
                'phone' => $order->recipient_phone,
                'address' => $order->recipient_address,
            ]
        ];

        // Transaction data
        $transactionData = [
            'transaction_details' => $transactionDetails,
            'item_details' => $itemDetails,
            'customer_details' => $customerDetails,
            'callbacks' => [
                'finish' => route('track.order', ['order_id' => $order->tracking_token])
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($transactionData);

            // Update order transaction_status to pending (now waiting for payment)
            $order->update([
                'transaction_status' => 'pending'
            ]);

            return response()->json([
                'success' => true,
                'snap_token' => $snapToken
            ]);
        } catch (\Exception $e) {
            \Log::error('Payment processing error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function callback(Request $request)
    {
        // Handle both JSON and form data from Midtrans
        $data = $request->json()->all() ?: $request->all();

        \Log::info('--- Midtrans Callback Start ---');
        \Log::info('Raw Data:', $data);

        $serverKey = config('midtrans.server_key');
        $rawOrderId = $data['order_id'] ?? null;
        $statusCode = $data['status_code'] ?? null;
        $grossAmount = $data['gross_amount'] ?? null;
        $signatureKey = $data['signature_key'] ?? null;
        $transactionStatus = $data['transaction_status'] ?? null;
        $paymentType = $data['payment_type'] ?? null;
        $fraudStatus = $data['fraud_status'] ?? null;

        if (!$rawOrderId || !$statusCode || !$grossAmount) {
            \Log::error('Missing required fields in callback', [
                'order_id' => $rawOrderId,
                'status_code' => $statusCode,
                'gross_amount' => $grossAmount
            ]);
            return response()->json(['success' => false, 'message' => 'Invalid data payload'], 400);
        }

        // Extract original Order ID (before the suffix)
        // Midtrans sending: ORDER-ID-TIMESTAMP
        $parts = explode('-', $rawOrderId);
        if (count($parts) > 1) {
            array_pop($parts);
            $orderId = implode('-', $parts);
        } else {
            $orderId = $rawOrderId;
        }

        // 1. Verify Signature (only if present - Midtrans server sends it, frontend doesn't)
        $isFromMidtransServer = !empty($signatureKey);

        if ($isFromMidtransServer) {
            $input = $rawOrderId . $statusCode . $grossAmount . $serverKey;
            $calculatedSignature = hash("sha512", $input);

            \Log::info('Signature Verification:', [
                'calculated' => $calculatedSignature,
                'received' => $signatureKey,
                'match' => ($calculatedSignature === $signatureKey)
            ]);

            if ($calculatedSignature !== $signatureKey) {
                \Log::warning('Invalid signature key detected!', [
                    'calculated' => $calculatedSignature,
                    'received' => $signatureKey
                ]);
                return response()->json(['success' => false, 'message' => 'Invalid signature'], 403);
            }
            \Log::info('Signature verified successfully');
        } else {
            \Log::info('Callback from frontend (no signature validation required)');
        }

        // 2. Find Order
        $order = Order::where('order_id', $orderId)->first();

        if (!$order) {
            \Log::error('Order not found in database', ['order_id' => $orderId]);
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        \Log::info('Order Found:', [
            'order_id' => $order->order_id,
            'current_status' => $order->transaction_status
        ]);

        // 3. Process Status Logic
        $newStatus = $order->transaction_status; // Default to current

        // CRITICAL: Don't revert status if it's already successful (settlement/capture)
        if (in_array($order->transaction_status, ['settlement', 'capture'])) {
            \Log::info('Order already paid, skipping status update', ['order_id' => $orderId]);
            return response()->json(['success' => true]);
        }

        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'challenge') {
                $newStatus = 'challenge';
            } else if ($fraudStatus == 'accept') {
                $newStatus = 'settlement';
            }
        } else if ($transactionStatus == 'settlement') {
            $newStatus = 'settlement';
        } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
            $newStatus = $transactionStatus;
        } else if ($transactionStatus == 'pending') {
            $newStatus = 'pending';
        }

        \Log::info('Status Transition:', [
            'midtrans_status' => $transactionStatus,
            'resolved_status' => $newStatus
        ]);

        // 4. Update Database
        $updateData = [
            'transaction_status' => $newStatus,
            'transaction_id' => $data['transaction_id'] ?? $order->transaction_id,
            'payment_type' => $paymentType ?? $order->payment_type,
            'transaction_time' => $data['transaction_time'] ?? now(),
        ];

        $order->update($updateData);
        \Log::info('Order updated in database');

        // 5. Success Post-Processing (Emails, etc.)
        if ($newStatus === 'settlement' && $order->wasChanged('transaction_status')) {
            try {
                $emailData = [
                    'order_id' => $order->order_id,
                    'tracking_token' => $order->tracking_token,
                    'transaction_time' => \Carbon\Carbon::parse($order->transaction_time)->format('d M Y H:i:s'),
                    'gross_amount' => $order->gross_amount,
                    'buyer_name' => $order->buyer_name,
                    'buyer_email' => $order->buyer_email,
                    'buyer_phone' => $order->buyer_phone,
                    'recipient_name' => $order->recipient_name,
                    'recipient_phone' => $order->recipient_phone,
                    'recipient_address' => $order->recipient_address,
                    'items' => $order->items,
                    'order_notes' => $order->order_notes
                ];

                Mail::to($order->buyer_email)->send(new PaymentSuccess($emailData));
                \Log::info('Confirmation email sent to: ' . $order->buyer_email);
            } catch (\Exception $e) {
                \Log::error('Email processing failed: ' . $e->getMessage());
            }
        }

        \Log::info('--- Midtrans Callback Processed Successfully ---');
        return response()->json(['success' => true]);
    }

    public function trackOrder($token)
    {
        $order = Order::where('tracking_token', $token)->firstOrFail();

        // Proactively sync status if it's still pending
        if (in_array($order->transaction_status, ['pending', 'awaiting_payment'])) {
            $this->syncPaymentStatus($order);
        }

        return view('track-order', compact('order'));
    }

    /**
     * Proactively sync status from Midtrans API
     * Useful for localhost or if callback fails
     */
    public function syncPaymentStatus(Order $order)
    {
        try {
            // If we don't have transaction_id, we can't easily sync
            if (!$order->transaction_id) {
                return;
            }

            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = config('midtrans.is_production');

            $status = \Midtrans\Transaction::status($order->transaction_id);

            if ($status) {
                // Handle both object and array response safe way
                $transactionStatus = is_object($status) ? $status->transaction_status : ($status['transaction_status'] ?? null);
                $fraudStatus = is_object($status) ? $status->fraud_status : ($status['fraud_status'] ?? null);
                $paymentType = is_object($status) ? $status->payment_type : ($status['payment_type'] ?? null);

                $newStatus = $order->transaction_status;

                if ($transactionStatus == 'capture') {
                    if ($fraudStatus == 'challenge') {
                        $newStatus = 'challenge';
                    } else if ($fraudStatus == 'accept') {
                        $newStatus = 'settlement';
                    }
                } else if ($transactionStatus == 'settlement') {
                    $newStatus = 'settlement';
                } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
                    $newStatus = $transactionStatus;
                }

                if ($newStatus !== $order->transaction_status) {
                    $order->update([
                        'transaction_status' => $newStatus,
                        'payment_type' => $paymentType ?? $order->payment_type,
                    ]);
                    \Log::info("Synced order {$order->order_id} status to {$newStatus} via proactive check.");
                }
            }
        } catch (\Exception $e) {
            \Log::error('Status sync error: ' . $e->getMessage());
        }
    }
}
