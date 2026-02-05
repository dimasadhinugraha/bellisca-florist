<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Selesai</title>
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

        .thank-you-box {
            border: 3px solid #000;
            padding: 20px;
            text-align: center;
            margin: 15px 0;
            background-color: #fff;
        }

        .thank-you-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .thank-you-title {
            font-size: 20px;
            font-weight: bold;
            margin: 10px 0;
            letter-spacing: 2px;
        }

        .thank-you-message {
            font-size: 12px;
            line-height: 1.6;
            margin: 15px 0;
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
            background-color: #fffbea;
        }

        .star-rating {
            font-size: 24px;
            color: #ffd700;
            margin: 10px 0;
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
                <div class="thank-you-box">
                    <div class="thank-you-icon">
                        <img src="{{ $message->embed(public_path('image/logo.jpeg')) }}" alt="Bellisca Florist"
                            style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%; border: 2px solid #000;">
                    </div>
                    <div class="thank-you-title">TERIMA KASIH!</div>
                    <div class="thank-you-message">
                        Halo <strong>{{ $order->buyer_name }}</strong>,<br><br>
                        Pesanan Anda telah selesai dan kami harap bunga sudah diterima dengan baik oleh
                        <strong>{{ $order->recipient_name }}</strong>.<br><br>
                        Terima kasih atas kepercayaan Anda memilih Bellisca Florist untuk momen spesial Anda!
                    </div>
                    <div class="star-rating">⭐⭐⭐⭐⭐</div>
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
                            {{ $order->transaction_time->format('d M Y, H:i') }}
                        </td>
                    </tr>
                    @if($order->shipped_at)
                        <tr>
                            <td style="padding: 4px 0; font-weight: bold;">DIKIRIM PADA</td>
                            <td style="padding: 4px 0; text-align: right;">{{ $order->shipped_at->format('d M Y, H:i') }}
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td style="padding: 4px 0; font-weight: bold;">STATUS</td>
                        <td style="padding: 4px 0; text-align: right; color: #16a34a; font-weight: bold;">✅ SELESAI</td>
                    </tr>
                </table>
            </div>

            <!-- Recipient Info -->
            <div class="section">
                <div class="section-title">PENERIMA</div>
                <div class="info-row">
                    <span class="info-label">NAMA</span>
                    <span class="info-value">{{ $order->recipient_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">NO. HP</span>
                    <span class="info-value">{{ $order->recipient_phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">ALAMAT</span>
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

            <!-- Invoice Link -->
            <div class="section">
                <div style="text-align: center;">
                    <p style="margin: 0 0 10px 0; font-size: 11px;">
                        Lihat invoice lengkap:
                    </p>
                    <a href="{{ route('track.order', $order->tracking_token) }}" class="btn">
                        LIHAT INVOICE & DETAIL
                    </a>
                    <p style="margin: 10px 0 0 0; font-size: 9px; word-break: break-all;">
                        {{ route('track.order', $order->tracking_token) }}
                    </p>
                </div>
            </div>

            <!-- Feedback Note -->
            <div class="section">
                <div class="note-box">
                    <strong>💐 PESAN DARI KAMI:</strong><br>
                    Kami sangat menghargai kepercayaan Anda!<br><br>

                    <strong>Untuk pesanan selanjutnya:</strong><br>
                    - Hubungi kami via WhatsApp: +62 895-2481-0752<br>
                    - Email: belliscaflorist@gmail.com<br>
                    - Kunjungi website kami untuk produk terbaru<br><br>

                    Jika ada masukan atau keluhan, jangan ragu untuk menghubungi kami.<br>
                    Kepuasan Anda adalah prioritas kami! 🌸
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
                    Terima kasih telah mempercayai kami<br>
                    untuk momen spesial Anda! 🌹
                </p>
                <p style="font-size: 9px;">
                    Email otomatis - jangan dibalas
                </p>
            </div>
        </div>
    </div>
</body>

</html>