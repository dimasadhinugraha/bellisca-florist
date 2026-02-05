@extends('layouts.app')

@section('title', $product->nama_produk . ' - Bellisca Florist')

@section('content')
  <!-- Breadcrumb & Header Space -->
  <section class="!pt-24 pb-8 bg-bg-primary">
    <div class="max-w-container mx-auto px-6">
      <nav class="flex gap-3 text-[10px] font-bold uppercase tracking-widest text-muted-light">
        <a href="{{ route('home') }}" class="hover:text-accent transition">{{ __('Home') }}</a>
        <span class="text-accent/30">/</span>
        <a href="{{ route('products') }}" class="hover:text-accent transition">{{ __('Collections') }}</a>
        <span class="text-accent/30">/</span>
        <span class="text-accent">{{ $product->nama_produk }}</span>
      </nav>
    </div>
  </section>

  <!-- Product Detail Section -->
  <section class="!pt-0 pb-32 bg-bg-primary">
    <div class="max-w-container mx-auto px-6">
      <div class="grid lg:grid-cols-12 gap-16 items-start">

        <!-- Product Gallery -->
        <div class="lg:col-span-7">
          <div class="aspect-[4/5] overflow-hidden bg-white border border-soft">
            <img src="{{ asset($product->foto) }}" alt="{{ $product->nama_produk }}"
              class="w-full h-full object-cover grayscale-[10%] hover:grayscale-0 transition duration-700">
          </div>
        </div>

        <!-- Product Info -->
        <div class="lg:col-span-5 lg:sticky lg:top-32">
          <div class="mb-10">
            <p class="text-[10px] uppercase tracking-[0.3em] text-accent font-bold mb-4">
              {{ __($product->kategori->nama_kategori) }}</p>
            <h1 class="text-4xl md:text-5xl font-bold text-muted mb-6 leading-tight">{{ $product->nama_produk }}</h1>
            <p class="text-2xl font-display italic text-muted-light">Rp {{ number_format($product->harga, 0, ',', '.') }}
            </p>
          </div>

          <div class="w-12 h-px bg-accent mb-10"></div>

          <div class="mb-12">
            <h4 class="text-[10px] font-bold uppercase tracking-widest text-muted mb-4">{{ __('The Details') }}</h4>
            <p class="text-muted-light leading-relaxed text-sm italic">
              {{ $product->deskripsi }}
            </p>
          </div>

          <!-- Order Actions -->
          <div class="space-y-8">
            <div class="flex items-center justify-between border-b border-soft pb-6">
              <span class="text-[10px] font-bold uppercase tracking-widest text-muted">{{ __('Quantity') }}</span>
              <div class="flex items-center gap-6">
                <button type="button" onclick="decreaseQty()"
                  class="text-muted-light hover:text-accent transition text-lg">-</button>
                <input type="number" id="jumlah"
                  class="w-12 text-center bg-transparent border-none focus:ring-0 text-sm font-bold text-muted" min="1"
                  value="1" readonly>
                <button type="button" onclick="increaseQty()"
                  class="text-muted-light hover:text-accent transition text-lg">+</button>
              </div>
            </div>

            <div class="grid grid-cols-1 gap-4">
              <button type="button" onclick="addToCart()" class="btn-minimal-solid !py-5">
                {{ __('Add to Selection') }}
              </button>
              <button type="button" onclick="buyNow()" class="btn-minimal-solid !bg-muted !border-muted !text-white hover:!bg-accent hover:!border-accent !py-5">
                {{ __('Express Checkout') }}
              </button>
            </div>
          </div>

          <!-- Trust Info -->
          <div class="mt-12 grid grid-cols-2 gap-8 pt-8 border-t border-soft">
            <div class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-widest text-muted-light">
              <i class="fas fa-truck text-accent/50"></i>
              <span>{{ __('Safe delivery') }}</span>
            </div>
            <div class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-widest text-muted-light">
              <i class="fas fa-certificate text-accent/50"></i>
              <span>{{ __('Freshness Guaranteed') }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Related Products -->
  @if($relatedProducts->count() > 0)
    <section class="py-32 bg-white border-t border-soft">
      <div class="max-w-container mx-auto px-6">
        <div class="text-center mb-20">
          <h4 class="text-[10px] font-bold uppercase tracking-[0.3em] text-accent mb-4">{{ __('You May Also Like') }}</h4>
          <h2 class="text-3xl font-bold text-muted">{{ __('Curated Alternatives') }}</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
          @foreach($relatedProducts->take(4) as $related)
            <div class="group">
              <a href="{{ route('products.show', $related->nama_produk) }}"
                class="block relative aspect-[4/5] overflow-hidden mb-6 bg-bg-secondary border border-soft group-hover:border-accent transition duration-500">
                <img src="{{ asset($related->foto) }}" alt="{{ $related->nama_produk }}"
                  class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
              </a>
              <div class="text-center">
                <p class="text-[9px] uppercase tracking-widest text-accent font-bold mb-2">
                  {{ __($related->kategori->nama_kategori) }}</p>
                <h3 class="text-base font-bold text-muted mb-2 group-hover:text-accent transition">
                  <a href="{{ route('products.show', $related->nama_produk) }}">{{ $related->nama_produk }}</a>
                </h3>
                <p class="text-xs font-display italic text-muted-light">Rp {{ number_format($related->harga, 0, ',', '.') }}
                </p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @push('scripts')
    <script>
      function increaseQty() {
        const input = document.getElementById('jumlah');
        input.value = parseInt(input.value) + 1;
      }

      function decreaseQty() {
        const input = document.getElementById('jumlah');
        if (parseInt(input.value) > 1) {
          input.value = parseInt(input.value) - 1;
        }
      }

      function addToCart() {
        const jumlah = document.getElementById('jumlah').value;
        const produk = "{{ $product->nama_produk }}";
        const harga = {{ $product->harga }};
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const existingIndex = cart.findIndex(item => item.id === "{{ $product->nama_produk }}");

        if (existingIndex > -1) {
          cart[existingIndex].quantity = parseInt(cart[existingIndex].quantity) + parseInt(jumlah);
        } else {
          cart.push({
            id: "{{ $product->nama_produk }}",
            nama: produk,
            harga: harga,
            quantity: parseInt(jumlah),
            foto: "{{ asset($product->foto) }}"
          });
        }

        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartBadge();
        showCartNotification(`${jumlah}x ${produk} {{ __('successfully added to cart!') }}`);
      }

      function buyNow() {
        addToCart();
        window.location.href = "{{ route('checkout') }}";
      }

      function updateCartBadge() {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        document.querySelectorAll('.cart-badge').forEach(badge => badge.textContent = totalItems);
      }
    </script>
  @endpush
@endsection