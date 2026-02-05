@extends('layouts.app')

@section('title', 'Secure Payment - Bellisca Florist')

@section('content')
    <section class="min-h-screen py-32 bg-bg-primary flex items-center">
        <div class="max-w-xl mx-auto px-6 w-full">
            <div class="bg-white border border-soft p-12 lg:p-16 text-center">
                <!-- Header -->
                <div class="mb-12">
                    <div class="w-12 h-px bg-accent mx-auto mb-8"></div>
                    <h1 class="text-3xl font-bold text-muted mb-4 tracking-tight">{{ __('Order Payment') }}</h1>
                    <p class="text-[10px] uppercase tracking-[0.3em] text-accent font-bold">{{ __('Order ID:') }}
                        {{ $order->order_id }}
                    </p>
                </div>

                <!-- Order Details -->
                <div class="space-y-8 mb-16">
                    <div class="flex justify-between items-baseline border-b border-soft pb-4">
                        <span
                            class="text-[10px] font-bold uppercase tracking-widest text-muted-light">{{ __('Selection Subtotal') }}</span>
                        <span class="text-sm font-display italic text-muted">Rp
                            {{ number_format($order->items_subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-baseline border-b border-soft pb-4">
                        <span
                            class="text-[10px] font-bold uppercase tracking-widest text-muted-light">{{ __('Validated Shipping') }}</span>
                        <span class="text-sm font-display italic text-muted">Rp
                            {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-baseline pt-4">
                        <span
                            class="text-[10px] font-bold uppercase tracking-[0.2em] text-accent">{{ __('Total Amount') }}</span>
                        <span class="text-3xl font-display font-bold text-muted italic">Rp
                            {{ number_format($order->total_with_shipping, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Admin Notes if any -->
                @if($order->admin_notes)
                    <div class="bg-bg-secondary p-8 mb-16 border border-soft italic">
                        <p class="text-[9px] uppercase tracking-widest font-bold text-accent mb-4 block not-italic">
                            {{ __('Note from our Florist') }}
                        </p>
                        <p class="text-xs text-muted-light leading-relaxed">"{{ $order->admin_notes }}"</p>
                    </div>
                @endif

                <!-- Payment Button -->
                <button id="pay-button" class="btn-minimal-solid w-full !py-5">
                    {{ __('Complete Payment') }}
                </button>

                <p class="mt-12 text-[9px] uppercase tracking-[0.3em] text-muted-light">
                    <i class="fas fa-shield-alt mr-2 text-accent/50"></i> {{ __('Secure Transaction via Midtrans') }}
                </p>
            </div>

            <div class="mt-12 text-center">
                <a href="{{ route('home') }}"
                    class="text-[9px] uppercase tracking-widest font-bold text-muted-light hover:text-accent transition">
                    {{ __('Return to Home') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Loading State Modal -->
    <div id="loadingModal"
        class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-muted/60 backdrop-blur-sm">
        <div class="bg-white p-12 text-center border border-soft">
            <div class="w-8 h-8 border-2 border-accent border-t-transparent rounded-full animate-spin mx-auto mb-6"></div>
            <p class="text-[10px] uppercase tracking-widest font-bold text-muted">{{ __('Opening Secure Gateway...') }}</p>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
        const payButton = document.getElementById('pay-button');
        const loadingModal = document.getElementById('loadingModal');

        payButton.onclick = function (e) {
            e.preventDefault();
            loadingModal.classList.remove('hidden');
            payButton.disabled = true;

            fetch("{{ route('payment.process', ['token' => $order->payment_token]) }}", {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }
            })
                .then(response => response.json())
                .then(data => {
                    loadingModal.classList.add('hidden');
                    payButton.disabled = false;
                    if (data.success) {
                        window.snap.pay(data.snap_token, {
                            onSuccess: (result) => confirmOnServer(result, true),
                            onPending: (result) => confirmOnServer(result, false),
                            onError: () => alert("{{ __('Payment failed!') }}"),
                            onClose: () => alert("{{ __('Payment window closed. You can try again or check your order status later.') }}")
                        });
                    } else {
                        alert(data.message || "{{ __('An error occurred.') }}");
                    }
                })
                .catch(error => {
                    loadingModal.classList.add('hidden');
                    payButton.disabled = false;
                    console.error(error);
                });
        };

        function confirmOnServer(result, shouldRedirect) {
            fetch("{{ route('payment.confirm') }}", {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                body: JSON.stringify({ order_id: "{{ $order->order_id }}", transaction_id: result.transaction_id })
            })
                .finally(() => {
                    if (shouldRedirect) {
                        window.location.href = "{{ route('track.order', ['order_id' => $order->tracking_token]) }}";
                    } else {
                        alert("{{ __('Payment instructions have been created. You can complete your payment and track your order status.') }}");
                    }
                });
        }
    </script>
@endpush