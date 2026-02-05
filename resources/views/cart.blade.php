@extends('layouts.app')

@section('title', 'Shopping Selection - Bellisca Florist')

@section('content')
  <!-- Header -->
  <section class="!pt-24 pb-8 bg-bg-primary">
    <div class="max-w-container mx-auto px-6">
      <nav class="flex gap-3 text-[10px] font-bold uppercase tracking-widest text-muted-light mb-8">
        <a href="{{ route('home') }}" class="hover:text-accent transition">{{ __('Home') }}</a>
        <span class="text-accent/30">/</span>
        <span class="text-accent">{{ __('Selection') }}</span>
      </nav>
      <h1 class="text-4xl font-bold text-muted">{{ __('Your Selection') }}</h1>
    </div>
  </section>

  <!-- Cart Section -->
  <section class="!pt-0 pb-32 min-h-[60vh] bg-bg-primary">
    <div class="max-w-container mx-auto px-6">
      <div class="grid lg:grid-cols-12 gap-16">

        <!-- Cart Items -->
        <div class="lg:col-span-8">
          <div id="cartContainer" class="border-t border-soft">
            <!-- Cart items will be inserted here -->
          </div>

          <!-- Empty Cart State -->
          <div id="emptyCart" class="hidden py-24 text-center border-t border-soft">
            <h3 class="text-xl font-bold text-muted mb-4 uppercase tracking-widest">{{ __('Your selection is empty') }}
            </h3>
            <p class="text-muted-light mb-12 italic">{{ __('Explore our collections to find your perfect arrangement.') }}
            </p>
            <a href="{{ route('products') }}" class="btn-minimal-solid">
              {{ __('Explore Collections') }}
            </a>
          </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-4">
          <div id="orderSummary" class="bg-bg-secondary p-10 lg:sticky lg:top-32 border border-soft">
            <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-accent mb-10 pb-4 border-b border-soft">
              {{ __('Selection Summary') }}
            </h3>

            <div class="space-y-6 mb-10">
              <div class="flex justify-between text-xs font-bold uppercase tracking-widest">
                <span class="text-muted-light">{{ __('Subtotal') }}</span>
                <span class="text-muted" id="subtotal">Rp 0</span>
              </div>
              <div class="flex justify-between text-xs font-bold uppercase tracking-widest">
                <span class="text-muted-light">{{ __('Handling') }}</span>
                <span class="text-muted">{{ __('Calculated at checkout') }}</span>
              </div>
              <div class="pt-6 border-t border-soft flex justify-between items-baseline">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-accent">{{ __('Estimated Total') }}</span>
                <span class="text-2xl font-display font-bold text-muted italic" id="total">Rp 0</span>
              </div>
            </div>

            <div class="space-y-4">
              <button onclick="proceedToCheckout()" class="btn-minimal-solid w-full !py-5">
                {{ __('Proceed to Checkout') }}
              </button>
              <button onclick="clearAllCart()"
                class="text-[9px] uppercase tracking-widest font-bold text-muted-light hover:text-red-500 transition block mx-auto py-2">
                {{ __('Clear All Selection') }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @push('scripts')
    <script>
      function renderCartPage() {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const cartContainer = document.getElementById('cartContainer');
        const emptyCart = document.getElementById('emptyCart');
        const orderSummary = document.getElementById('orderSummary');

        if (cart.length === 0) {
          cartContainer.innerHTML = '';
          emptyCart.classList.remove('hidden');
          orderSummary.classList.add('hidden');
          return;
        }

        emptyCart.classList.add('hidden');
        orderSummary.classList.remove('hidden');

        let html = '';
        let total = 0;

        cart.forEach((item, index) => {
          const subtotal = item.harga * item.quantity;
          total += subtotal;

          html += `
                        <div class="py-10 border-b border-soft group">
                          <div class="flex flex-col md:flex-row gap-10">
                            <a href="/products/${item.nama}" class="w-full md:w-32 aspect-square flex-shrink-0 overflow-hidden bg-white border border-soft">
                              <img src="${item.foto}" alt="${item.nama}" class="w-full h-full object-cover grayscale-[10%] group-hover:grayscale-0 transition duration-500">
                            </a>

                            <div class="flex-1">
                              <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-xl font-bold text-muted hover:text-accent transition"><a href="/products/${item.nama}">${item.nama}</a></h3>
                                    <p class="text-[9px] uppercase tracking-widest text-accent font-bold mt-2">Rp ${item.harga.toLocaleString('id-ID')}</p>
                                </div>
                                <button onclick="removeCartItem(${index})" class="text-muted-light hover:text-red-500 transition text-xs uppercase tracking-widest font-bold">
                                    {{ __('Remove') }}
                                </button>
                              </div>

                              <div class="flex items-center justify-between mt-auto">
                                <div class="flex items-center gap-6 border-b border-soft pb-2 min-w-[100px]">
                                  <button onclick="updateCartQuantity(${index}, -1)" class="text-muted-light hover:text-accent transition text-lg">-</button>
                                  <span class="text-xs font-bold text-muted w-8 text-center">${item.quantity}</span>
                                  <button onclick="updateCartQuantity(${index}, 1)" class="text-muted-light hover:text-accent transition text-lg">+</button>
                                </div>
                                <p class="text-lg font-display italic text-muted-light">Rp ${subtotal.toLocaleString('id-ID')}</p>
                              </div>
                            </div>
                          </div>
                        </div>
                      `;
        });

        cartContainer.innerHTML = html;
        document.getElementById('subtotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('total').textContent = 'Rp ' + total.toLocaleString('id-ID');
      }

      function updateCartQuantity(index, change) {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        cart[index].quantity += change;
        if (cart[index].quantity <= 0) cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCartPage();
        updateCartBadge();
      }

      function removeCartItem(index) {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCartPage();
        updateCartBadge();
      }

      function clearAllCart() {
        if (confirm("{{ __('Remove all items from your selection?') }}")) {
          localStorage.setItem('cart', '[]');
          renderCartPage();
          updateCartBadge();
        }
      }

      function proceedToCheckout() {
        window.location.href = '{{ route('checkout') }}';
      }

      document.addEventListener('DOMContentLoaded', renderCartPage);
    </script>
  @endpush
@endsection