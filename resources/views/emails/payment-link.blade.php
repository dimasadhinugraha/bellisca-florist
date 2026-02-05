<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ __('Payment Link') }} - Order {{ $order->order_id }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 2px solid #f8f9fa;
        }

        .content {
            padding: 30px 0;
        }

        .order-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }

        .button {
            display: block;
            width: 200px;
            margin: 30px auto;
            padding: 15px 25px;
            background: #FF7FB6;
            color: white !important;
            text-decoration: none;
            text-align: center;
            border-radius: 50px;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #777;
            margin-top: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            color: #777;
            font-weight: normal;
        }

        td {
            padding: 5px 0;
        }

        .total {
            font-weight: bold;
            font-size: 18px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Bellisca Florist</h1>
    </div>

    <div class="content">
        <h2>{{ __('Hello') }}, {{ $order->buyer_name }}!</h2>
        <p>{{ __('We have confirmed your order and calculated the shipping cost. Your order is now ready for payment.') }}
        </p>

        <div class="order-summary">
            <h3>{{ __('Order Summary') }}</h3>
            <p><strong>Order ID:</strong> {{ $order->order_id }}</p>
            <p><strong>{{ __('Shipping Address') }}:</strong><br>{{ $order->recipient_address }}</p>

            <table>
                <tr>
                    <th>{{ __('Items Total') }}</th>
                    <td style="text-align: right;">Rp {{ number_format($order->gross_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>{{ __('Shipping Cost') }}</th>
                    <td style="text-align: right;">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                </tr>
                <tr class="total">
                    <th>{{ __('Total Amount') }}</th>
                    <td style="text-align: right; color: #FF7FB6;">Rp
                        {{ number_format($order->total_with_shipping, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        @if($order->admin_notes)
            <div style="background: #e7f3ff; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <p style="margin: 0; font-size: 14px;">
                    <strong>{{ __('Notes from florist') }}:</strong><br>{{ $order->admin_notes }}</p>
            </div>
        @endif

        <p>{{ __('Please complete your payment by clicking the button below:') }}</p>

        <a href="{{ $order->payment_link }}" class="button">{{ __('Pay Now') }}</a>

        <p>{{ __('If the button above doesn\'t work, you can copy and paste the following link into your browser:') }}<br>
            <span style="font-size: 12px; color: #FF7FB6;">{{ $order->payment_link }}</span>
        </p>

        <p>{{ __('Thank you for shopping with Bellisca Florist!') }}</p>
    </div>

    <div class="footer">
        &copy; {{ date('Y') }} Bellisca Florist. All rights reserved.
    </div>
</body>

</html>