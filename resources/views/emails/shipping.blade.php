<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Dikirim</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            line-height: 1.4;
            color: #000;
            margin: 0;
            padding: 20px 10px;
            background-color: #f5f5f5;
        }

        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
        }

        .container {
            background-color: #ffffff;
            border: 3px solid #000;
            padding: 0;
        }

        .header {
            text-align: center;
            padding: 15px;
            background-color: #000;
            color: #fff;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
            letter-spacing: 2px;
        }

        .header p {
            margin: 5px 0 0 0;
            font-size: 10px;
        }

        .section {
            padding: 15px;
            border-bottom: 2px dashed #ccc;
        }

        .section:last-of-type {
            border-bottom: none;
        }

        .section-title {
            background-color: #000;
            color: #fff;
            padding: 8px 12px;
            font-weight: bold;
            margin: -15px -15px 12px -15px;
            font-size: 11px;
            letter-spacing: 1px;
        }

        .tracking-box {
            border: 2px solid #000;
            padding: 15px;
            text-align: center;
            margin: 15px 0;
            background-color: #000;
        }

        .tracking-label {
            font-size: 10px;
            margin-bottom: 8px;
            letter-spacing: 1px;
            color: #fff;
        }

        .tracking-number {
            background-color: #333;
            border: 2px dashed #fff;
            font-size: 18px;
            font-weight: bold;
            padding: 12px;
            letter-spacing: 3px;
            margin: 10px 0;
            color: #fff;
        }

        .courier {
            font-size: 14px;
            font-weight: bold;
            margin-top: 8px;
            color: #fff;
        }

        .btn {
            display: inline-block;
            background-color: #000;
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            margin: 10px 0;
            font-weight: bold;
            font-size: 11px;
            border: 2px solid #000;
            letter-spacing: 1px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px dashed #ddd;
            font-size: 11px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: bold;
        }

        .info-value {
            text-align: right;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 11px;
        }

        .items-table th {
            background-color: #000;
            color: #fff;
            padding: 8px;
            text-align: left;
            font-size: 10px;
            letter-spacing: 1px;
        }

        .items-table td {
            padding: 8px;
            border-bottom: 1px dashed #ccc;
        }

        .total-row {
            background-color: #000;
            color: #fff;
            font-weight: bold;
        }

        .total-row td {
            border-bottom: none;
        }

        .footer {
            text-align: center;
            padding: 15px;
            font-size: 10px;
            background-color: #f5f5f5;
        }

        .dashed-line {
            border-top: 2px dashed #ccc;
            margin: 15px 0;
        }

        .note-box {
            border: 2px solid #000;
            padding: 12px;
            margin: 15px 0;
            font-size: 10px;
            line-height: 1.6;
        }
    </style>
</head>

<body>
    <div class="email-wrapper">
        <div class="container">
            <div class="header">
                <h1>BELLISCA FLORIST</h1>
                <p>TOKO BUNGA TERPERCAYA</p>
            </div>

            <div class="section">
                <div class="section-title">PESANAN DIKIRIM</div>
                <p style="margin: 0; font-size: 11px; text-align: center;">
                    Halo <strong>{{ $order->buyer_name }}</strong>,<br>
                    Pesanan Anda telah dikirim!
                </p>
            </div>

            <!-- Tracking Information -->
            <div class="section">
                <div class="tracking-box">
                    <div class="tracking-label">NOMOR RESI PENGIRIMAN</div>
                    <div class="tracking-number">{{ $order->tracking_number }}</div>
                    <div class="courier">VIA {{ strtoupper($order->courier) }}</div>
                </div>

                <div style="text-align: center;">
                    <a href="{{ getTrackingUrl($order->courier, $order->tracking_number) }}" class="btn"
                        target="_blank">
                        LACAK DI WEBSITE {{ strtoupper($order->courier) }}
                    </a>
                </div>

                <div class="dashed-line"></div>

                <div style="text-align: center; margin-top: 15px;">
                    <p style="margin: 0 0 10px 0; font-size: 11px;">
                        Lihat invoice dan status lengkap:
                    </p>
                    <a href="{{ route('track.order', $order->tracking_token) }}" class="btn">
                        LIHAT INVOICE & DETAIL LENGKAP
                    </a>
                    <p style="margin: 10px 0 0 0; font-size: 9px; word-break: break-all;">
                        {{ route('track.order', $order->tracking_token) }}
                    </p>
                </div>
            </div>

            <!-- Order Info -->
            <div class="section">
                <div class="section-title">INFORMASI PESANAN</div>
                <table style="width: 100%; font-size: 11px; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 4px 0; font-weight: bold; width: 40%;">ORDER ID</td>
                        <td style="padding: 4px 0; text-align: right; font-family: monospace;">{{ $order->order_id }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 0; font-weight: bold;">TANGGAL PESAN</td>
                        <td style="padding: 4px 0; text-align: right;">
                            {{ $order->transaction_time->format('d M Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 0; font-weight: bold;">DIKIRIM PADA</td>
                        <td style="padding: 4px 0; text-align: right;">{{ $order->shipped_at->format('d M Y, H:i') }}
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 0; font-weight: bold;">STATUS</td>
                        <td style="padding: 4px 0; text-align: right; color: #7c3aed; font-weight: bold;">📦 DIKIRIM
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Shipping Address -->
            <div class="section">
                <div class="section-title">ALAMAT PENGIRIMAN</div>
                <div class="info-row">
                    <span class="info-label">PENERIMA : </span>
                    <span class="info-value">{{ $order->recipient_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">NO. HP : </span>
                    <span class="info-value">{{ $order->recipient_phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">ALAMAT : </span>
                    <span class="info-value"
                        style="text-align: right; max-width: 60%;">{{ $order->recipient_address }}</span>
                </div>
            </div>

            <!-- Order Items -->
            <div class="section">
                <div class="section-title">DETAIL PESANAN</div>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>PRODUK</th>
                            <th style="text-align: center;">QTY</th>
                            <th style="text-align: right;">SUBTOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td style="text-align: center;">{{ $item['quantity'] }}</td>
                                <td style="text-align: right;">Rp
                                    {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <td colspan="2">TOTAL</td>
                            <td style="text-align: right;">Rp {{ number_format($order->gross_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Notes -->
            <div class="section">
                <div class="note-box">
                    <strong>CATATAN PENTING:</strong><br>
                    - Pastikan ada yang menerima paket di alamat tujuan<br>
                    - Lacak paket secara berkala melalui link di atas<br>
                    - Hubungi kurir jika ada kendala pengiriman<br>
                    - Periksa kondisi paket sebelum diterima<br>
                    - Simpan link invoice untuk referensi
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p><strong>BELLISCA FLORIST</strong></p>
                <p>Rawa Belong, Jakarta Barat</p>
                <p>WA: +62 895-2481-0752</p>
                <p>belliscaflorist@gmail.com</p>
                <div class="dashed-line"></div>
                <p style="margin-top: 10px;">
                    Terima kasih atas kepercayaan Anda
                </p>
                <p style="font-size: 9px;">
                    Email otomatis - jangan dibalas
                </p>
            </div>
        </div>
    </div>
</body>

</html>

@php
    function getTrackingUrl($courier, $trackingNumber)
    {
        $trackingUrls = [
            'JNE' => 'https://www.jne.co.id/tracking-package',
            'J&T' => 'https://www.jet.co.id/track',
            'SiCepat' => 'https://www.sicepat.com/checkAwb',
            'Anteraja' => 'https://anteraja.id/tracking',
            'ID Express' => 'https://www.idexpress.com/tracking',
            'Ninja Xpress' => 'https://www.ninjaxpress.co/id-id/tracking',
            'Grab Express' => 'https://www.grab.com/id/express/',
            'Gojek' => 'https://www.gojek.com/gosend/'
        ];

        return $trackingUrls[$courier] ?? '#';
    }
@endphp