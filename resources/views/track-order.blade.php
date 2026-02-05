<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Journey of Your Blooms') }} - Bellisca Florist</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Poppins:wght@300;400;600;700&display=swap"
        rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        accent: '#8d5d46',
                        'accent-dark': '#704936',
                        muted: '#3d332a',
                        'muted-light': '#7a6a5b',
                        'bg-primary': '#fdfbf7',
                        'bg-secondary': '#f9f5f0',
                        'soft': '#e5e1da',
                    },
                    fontFamily: {
                        serif: ['"Playfair Display"', 'serif'],
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fdfbf7;
            color: #3d332a;
        }

        h1,
        h2,
        h3,
        h4 {
            font-family: 'Playfair Display', serif;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white;
                padding: 0;
            }

            .print-area {
                display: block !important;
                width: 100%;
                border: none;
                padding: 0;
            }
        }

        .timeline-line {
            position: absolute;
            left: 11px;
            top: 24px;
            bottom: -24px;
            width: 1px;
            background-color: #e5e1da;
        }

        .timeline-step:last-child .timeline-line {
            display: none;
        }
    </style>
</head>

<body class="min-h-screen">
    <!-- Navbar (Simplified) -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-soft sticky top-0 z-50 py-6 no-print">
        <div class="max-w-6xl mx-auto px-6 flex justify-between items-center">
            <a href="{{ route('home') }}" class="font-serif text-2xl font-bold text-muted tracking-tight">Bellisca
                Florist</a>
            <a href="{{ route('home') }}"
                class="text-[10px] font-bold uppercase tracking-widest text-muted-light hover:text-accent transition">
                <i class="fas fa-home mr-2"></i> {{ __('Home') }}
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-6 !py-12">
        <!-- Header Info -->
        <div class="mb-12 no-print">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 border-b border-soft pb-12">
                <div>
                    <h4 class="text-[10px] font-bold uppercase tracking-[0.4em] text-accent mb-4">
                        {{ __('Order Status') }}
                    </h4>
                    <h1 class="text-4xl md:text-5xl font-bold text-muted mb-2 tracking-tight">
                        {{ __('The Journey of Your Blooms') }}
                    </h1>
                    <p class="text-muted-light italic text-sm">{{ __('Real-time tracking for Order ID:') }} <span
                            class="text-accent font-bold not-italic ml-1">#{{ $order->order_id }}</span></p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden md:block">
                        <p class="text-[9px] uppercase tracking-widest font-bold text-muted-light mb-1">
                            {{ __('Payment Status') }}
                        </p>
                        <p
                            class="text-sm font-bold uppercase tracking-widest {{ in_array($order->transaction_status, ['settlement', 'capture']) ? 'text-green-600' : 'text-accent' }}">
                            @if(in_array($order->transaction_status, ['settlement', 'capture']))
                                ✓ {{ __('PAID') }}
                            @elseif($order->transaction_status === 'pending' || $order->transaction_status === 'awaiting_payment')
                                <span class="flex flex-col items-end gap-2">
                                    <span class="text-orange-500">{{ __('Waiting for payment') }}</span>
                                    <a href="{{ route('payment.page', ['token' => $order->payment_token]) }}"
                                        class="text-[9px] px-3 py-1 bg-accent text-white hover:bg-accent-dark transition no-print">
                                        {{ __('Pay Now') }}
                                    </a>
                                </span>
                            @else
                                {{ str_replace('_', ' ', strtoupper($order->transaction_status)) }}
                            @endif
                        </p>
                    </div>
                    <button onclick="window.print()"
                        class="w-12 h-12 flex items-center justify-center border border-soft hover:border-accent hover:text-accent transition">
                        <i class="fas fa-print"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-16 lg:gap-24">
            <!-- Tracking Timeline -->
            <div class="lg:col-span-7 no-print">
                <div class="space-y-12">
                    @php
                        $steps = [
                            'pending' => ['label' => __('Order Received')],
                            'processing' => ['label' => __('Crafting Your Arrangement')],
                            'packed' => ['label' => __('Carefully Wrapped')],
                            'shipped' => ['label' => __('Out for Delivery')],
                            'delivered' => ['label' => __('Delivered with Love')],
                        ];
                        $statusKeys = array_keys($steps);
                        $currentIdx = array_search($order->order_status, $statusKeys);
                    @endphp

                    @foreach($steps as $key => $step)
                        @php
                            $idx = array_search($key, $statusKeys);
                            $isDone = $idx <= $currentIdx;
                            $isCurrent = $key === $order->order_status;
                        @endphp
                        <div class="timeline-step relative flex gap-8 group">
                            <div class="timeline-line"></div>
                            <div
                                class="relative z-10 w-6 h-6 rounded-full border-2 {{ $isDone ? 'border-accent bg-accent' : 'border-soft bg-white' }} flex items-center justify-center transition duration-500">
                                @if($isDone) <i class="fas fa-check text-[10px] text-white"></i> @endif
                            </div>
                            <div class="pb-12 border-b border-soft flex-1 last:border-0">
                                <h3
                                    class="text-lg font-bold {{ $isDone ? 'text-muted' : 'text-muted-light' }} mb-2 {{ $isCurrent ? 'italic' : '' }}">
                                    {{ $step['label'] }}
                                    @if($isCurrent) <span
                                        class="ml-4 text-[9px] uppercase tracking-widest font-bold text-accent bg-bg-secondary px-2 py-1">{{ __('Currently Here') }}</span>
                                    @endif
                                </h3>
                                @if($isDone)
                                    <p class="text-xs text-muted-light italic leading-relaxed">
                                        @if($key === 'pending') {{ __('Your selection has been received and confirmed.') }}
                                        @elseif($key === 'processing')
                                            {{ __('Our florists are hand-selecting the freshest blooms for your arrangement.') }}
                                        @elseif($key === 'packed')
                                            {{ __('Your blooms are safely wrapped and ready for their journey.') }}
                                        @elseif($key === 'shipped')
                                            {{ __('Your arrangement is currently with our courier partners.') }}
                                        @elseif($key === 'delivered') {{ __('The blooms have found their new home.') }}
                                        @endif
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($order->tracking_number)
                    <div class="mt-20 p-10 bg-bg-secondary border border-soft italic">
                        <h4 class="text-[10px] font-bold uppercase tracking-[0.2em] text-accent mb-6 not-italic">
                            {{ __('Courier Details') }}
                        </h4>
                        <div class="grid grid-cols-2 gap-8 text-xs text-muted-light">
                            <div>
                                <p class="not-italic font-bold text-muted mb-1">{{ __('Courier') }}</p>
                                <p>{{ $order->courier }}</p>
                            </div>
                            <div>
                                <p class="not-italic font-bold text-muted mb-1">{{ __('Tracking Code') }}</p>
                                <p class="font-mono">{{ $order->tracking_number }}</p>
                            </div>
                        </div>
                        <a href="{{ getTrackingUrl($order->courier, $order->tracking_number) }}" target="_blank"
                            class="mt-8 block text-[10px] font-bold uppercase tracking-widest text-accent hover:text-accent-dark transition not-italic">
                            {{ __('Track on Official Website') }} →
                        </a>
                    </div>
                @endif
            </div>

            <!-- Receipt/Invoice -->
            <div class="lg:col-span-5 print-area">
                <div class="bg-white border border-soft p-10 lg:p-12 lg:sticky lg:top-32">
                    <div class="text-center mb-12">
                        <h2 class="text-2xl font-bold text-muted mb-2">{{ __('Receipt') }}</h2>
                        <div class="w-8 h-px bg-accent mx-auto mb-6"></div>
                        <p class="text-[9px] uppercase tracking-widest text-muted-light">
                            {{ $order->transaction_time->format('d F Y') }}
                        </p>
                    </div>

                    <div class="space-y-10 mb-12">
                        <div>
                            <h4 class="text-[9px] uppercase tracking-[0.2em] font-bold text-accent mb-4">
                                {{ __('Purchased By') }}
                            </h4>
                            <p class="text-xs font-bold text-muted uppercase tracking-widest mb-1">
                                {{ $order->buyer_name }}
                            </p>
                            <p class="text-[11px] text-muted-light italic">{{ $order->buyer_email }}</p>
                        </div>
                        <div>
                            <h4 class="text-[9px] uppercase tracking-[0.2em] font-bold text-accent mb-4">
                                {{ __('Sent To') }}
                            </h4>
                            <p class="text-xs font-bold text-muted uppercase tracking-widest mb-1">
                                {{ $order->recipient_name }}
                            </p>
                            <p class="text-[11px] text-muted-light italic leading-relaxed">
                                {{ $order->recipient_address }}
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-soft pt-10 mb-10">
                        <h4 class="text-[9px] uppercase tracking-[0.2em] font-bold text-accent mb-8">
                            {{ __('Selections') }}
                        </h4>
                        <table class="w-full text-xs italic">
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td class="py-3 text-muted pr-4">{{ $item['name'] }} <span
                                                class="not-italic text-[9px] ml-2 text-muted-light">x{{ $item['quantity'] }}</span>
                                        </td>
                                        <td class="py-3 text-right text-muted-light">Rp
                                            {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="border-t border-soft pt-10 space-y-4">
                        <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest">
                            <span class="text-muted-light">{{ __('Selection Total') }}</span>
                            <span class="text-muted">Rp {{ number_format($order->items_subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest">
                            <span class="text-muted-light">{{ __('Shipping') }}</span>
                            <span class="text-muted">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-baseline pt-4 border-t border-soft">
                            <span
                                class="text-[10px] font-bold uppercase tracking-[0.2em] text-accent">{{ __('Total Amount') }}</span>
                            <span class="text-2xl font-display font-bold text-muted italic">Rp
                                {{ number_format($order->gross_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @if($order->order_notes)
                        <div class="mt-12 text-[10px] text-muted-light leading-relaxed italic border-t border-soft pt-8">
                            <span
                                class="not-italic font-bold uppercase tracking-widest text-accent block mb-2">{{ __('Notes') }}:</span>
                            "{{ $order->order_notes }}"
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <footer class="py-20 border-t border-soft no-print">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <p class="text-[10px] uppercase tracking-[0.3em] text-muted-light">© {{ date('Y') }} Bellisca Florist.
                {{ __('Handcrafted for Beauty.') }}
            </p>
        </div>
    </footer>
</body>

</html>
@php
    function getTrackingUrl($courier, $trackingNumber)
    {
        $urls = ['JNE' => 'https://www.jne.co.id/tracking-package', 'J&T' => 'https://www.jet.co.id/track', 'Gojek' => 'https://www.gojek.com/gosend/'];
        return $urls[$courier] ?? '#';
    }
@endphp