<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            line-height: 1.3;
            color: #000;
            margin: 0;
            padding: 20px 10px;
            background-color: #f5f5f5;
            font-size: 11px;
        }

        .receipt-wrapper {
            max-width: 400px;
            margin: 0 auto;
        }

        .receipt {
            background-color: #ffffff;
            border: 2px solid #000;
            padding: 15px;
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .dashed {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }

        .row-single {
            margin: 3px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
        }

        td,
        th {
            padding: 3px 2px;
            text-align: left;
        }

        .right {
            text-align: right;
        }

        .total-line {
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 5px 0 !important;
            font-weight: bold;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="receipt-wrapper">
        <div class="receipt">
            <!-- Header -->
            <div class="center bold" style="font-size: 16px; letter-spacing: 3px;">
                BELLISCA FLORIST
            </div>
            <div class="center" style="font-size: 9px; margin-top: 2px;">
                Rawa Belong, Jakarta Barat
            </div>
            <div class="center" style="font-size: 9px;">
                WA: +62 895-2481-0752
            </div>

            <div class="dashed"></div>

            <!-- Payment Status -->
            <div class="center bold" style="font-size: 13px; margin: 8px 0;">
                ✓ PEMBAYARAN LUNAS
            </div>

            <div class="dashed"></div>

            <!-- Order Info -->
            <table style="width: 100%; font-size: 11px; border-collapse: collapse;">
                <tr>
                    <td style="padding: 4px 0; font-weight: bold; width: 40%;">ORDER ID</td>
                    <td style="padding: 4px 0; text-align: right; font-family: monospace;">{{ $orderData['order_id'] }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; font-weight: bold;">TANGGAL</td>
                    <td style="padding: 4px 0; text-align: right;">{{ $orderData['transaction_time'] }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; font-weight: bold;">STATUS</td>
                    <td style="padding: 4px 0; text-align: right; color: #16a34a; font-weight: bold;">✓ LUNAS</td>
                </tr>
            </table>

            <div class="dashed"></div>

            <!-- Pembeli -->
            <div class="bold" style="margin: 5px 0;">PEMBELI:</div>
            <div class="row-single">{{ $orderData['buyer_name'] }}</div>
            <div class="row-single">{{ $orderData['buyer_email'] }}</div>
            <div class="row-single">{{ $orderData['buyer_phone'] }}</div>

            <div class="dashed"></div>

            <!-- Penerima -->
            <div class="bold" style="margin: 5px 0;">PENERIMA:</div>
            <div class="row-single">{{ $orderData['recipient_name'] }}</div>
            <div class="row-single">{{ $orderData['recipient_phone'] }}</div>
            <div class="row-single">{{ $orderData['recipient_address'] }}</div>

            <div class="dashed"></div>

            <!-- Items -->
            <table>
                <tr>
                    <td class="bold">ITEM</td>
                    <td class="bold center" style="width: 30px;">QTY</td>
                    <td class="bold right" style="width: 80px;">HARGA</td>
                </tr>
                <tr>
                    <td colspan="3" style="padding: 0;">
                        <div class="dashed" style="margin: 2px 0;"></div>
                    </td>
                </tr>
                @foreach($orderData['items'] as $item)
                    <tr>
                        <td style="font-size: 10px;">{{ $item['name'] }}</td>
                        <td class="center">{{ $item['quantity'] }}</td>
                        <td class="right">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </table>

            <div class="dashed"></div>

            <!-- Total -->
            <div class="row total-line">
                <span>TOTAL</span>
                <span>Rp {{ number_format($orderData['gross_amount'], 0, ',', '.') }}</span>
            </div>

            <div class="dashed"></div>

            @if(isset($orderData['order_notes']) && $orderData['order_notes'])
                <!-- Notes -->
                <div class="bold" style="margin: 5px 0;">CATATAN:</div>
                <div class="row-single" style="font-size: 10px; font-style: italic;">
                    {{ $orderData['order_notes'] }}
                </div>

                <div class="dashed"></div>
            @endif

            <!-- Tracking -->
            <div class="center bold" style="margin: 8px 0;">
                LACAK PESANAN
            </div>
            <div class="center" style="font-size: 9px; margin-bottom: 5px;">
                Lihat status dan invoice lengkap
            </div>
            <div class="center">
                <a href="{{ route('track.order', $orderData['tracking_token']) }}" style="display: inline-block; background: #000; color: #fff; 
                      padding: 8px 15px; text-decoration: none; font-weight: bold;
                      font-size: 10px; letter-spacing: 1px;">
                    LIHAT STATUS
                </a>
            </div>
            <div class="center" style="font-size: 8px; margin-top: 5px; word-break: break-all;">
                {{ route('track.order', $orderData['tracking_token']) }}
            </div>

            <div class="dashed"></div>

            <!-- Footer -->
            <div class="center" style="margin-top: 10px;">
                <div style="font-size: 10px;">Terima kasih atas kepercayaan Anda</div>
                <div style="font-size: 8px; margin-top: 5px;">Email otomatis - jangan dibalas</div>
                <div class="bold" style="margin-top: 8px; font-size: 9px;">belliscaflorist@gmail.com</div>
            </div>

            <div class="dashed"></div>

            <div class="center" style="font-size: 8px; margin-top: 5px;">
                *** SIMPAN STRUK INI ***
            </div>
        </div>
    </div>
</body>

</html>