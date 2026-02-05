@extends('layouts.app')

@section('title', 'Collections - Bellisca Florist')

@section('content')
  <!-- Header -->
  <section class="relative !pt-32 pb-20 overflow-hidden border-b border-soft">
    <!-- Background Image with Parallax-like feel -->
    <div class="absolute inset-0 z-0">
      <img src="{{ asset('image/belisca.png') }}" class="w-full h-full object-cover opacity-15 scale-105">
      <div class="absolute inset-0 bg-gradient-to-b from-bg-secondary/80 via-white/40 to-white"></div>
    </div>

    <div class="relative z-10 max-w-container mx-auto px-6 text-center">
      <h1 class="text-4xl md:text-6xl font-bold text-muted mb-6 tracking-tight">{{ __('Our Collections') }}</h1>
      <p class="text-muted-light max-w-2xl mx-auto text-sm md:text-base mb-10 italic leading-relaxed">
        {{ __('A curated selection of the season\'s most exquisite blooms, hand-arranged for your most precious moments.') }}
      </p>

      <!-- Minimalist Breadcrumb -->
      <nav class="flex justify-center gap-3 text-[10px] font-bold uppercase tracking-widest text-muted-light">
        <a href="{{ route('home') }}" class="hover:text-accent transition">{{ __('Home') }}</a>
        <span class="text-accent/30">/</span>
        <span class="text-accent">{{ __('Collections') }}</span>
      </nav>
    </div>
  </section>

  <!-- Filter Bar -->
  <section class="py-6 bg-white border-b border-soft sticky top-[72px] z-40">
    <div class="max-w-container mx-auto px-6">
      <div class="flex flex-col md:flex-row justify-between items-center gap-8 md:gap-6">
        <!-- Multi-category filter -->
        <div class="w-full md:w-auto relative group">
          <!-- Scroll Indicators -->
          <div id="index-scroll-left"
            class="md:hidden absolute left-2 top-1/2 -translate-y-1/2 z-10 text-accent opacity-0 transition-opacity duration-300 pointer-events-none">
            <i class="fas fa-chevron-left animate-pulse"></i>
          </div>
          <div id="index-scroll-right"
            class="md:hidden absolute right-2 top-1/2 -translate-y-1/2 z-10 text-accent opacity-0 transition-opacity duration-300 pointer-events-none">
            <i class="fas fa-chevron-right animate-pulse"></i>
          </div>

          <div id="index-category-scroll" class="overflow-x-auto no-scrollbar scroll-smooth">
            <div
              class="flex md:flex-wrap items-center gap-x-8 text-[10px] font-bold uppercase tracking-widest whitespace-nowrap min-w-max pb-1 md:pb-0">
              <a href="{{ route('products', ['sort' => request('sort', 'latest')]) }}"
                class="{{ !request('kategori') ? 'text-accent border-b-2 border-accent' : 'text-gray-400 hover:text-accent' }} transition pb-1">
                {{ __('All') }}
              </a>
              @foreach($categories as $cat)
                <a href="{{ route('products', ['kategori' => $cat->nama_kategori, 'sort' => request('sort', 'latest')]) }}"
                  class="{{ request('kategori') == $cat->nama_kategori ? 'text-accent border-b-2 border-accent' : 'text-gray-400 hover:text-accent' }} transition pb-1">
                  {{ __($cat->nama_kategori) }}
                </a>
              @endforeach
            </div>
          </div>
        </div>

        <!-- Sorting -->
        <div
          class="flex items-center gap-4 border-t md:border-t-0 border-soft pt-6 md:pt-0 w-full md:w-auto justify-between md:justify-end">
          <span class="text-[10px] font-bold uppercase tracking-widest text-muted-light">{{ __('Sort By') }}</span>
          <form method="GET" action="{{ route('products') }}">
            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            <select name="sort" onchange="this.form.submit()"
              class="bg-transparent text-[10px] font-bold uppercase tracking-widest text-muted border-none focus:ring-0 cursor-pointer pr-8 py-0">
              <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>{{ __('Newest') }}</option>
              <option value="low-high" {{ request('sort') == 'low-high' ? 'selected' : '' }}>{{ __('Price Asc') }}</option>
              <option value="high-low" {{ request('sort') == 'high-low' ? 'selected' : '' }}>{{ __('Price Desc') }}</option>
              <option value="name-az" {{ request('sort') == 'name-az' ? 'selected' : '' }}>{{ __('A to Z') }}</option>
            </select>
          </form>
        </div>
      </div>
    </div>
  </section>

  <main class="py-24 bg-bg-primary">
    <div class="max-w-container mx-auto px-6">
      @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-12 gap-y-20">
          @foreach($products as $product)
            <div class="group">
              <a href="{{ route('products.show', $product->nama_produk) }}"
                class="block relative aspect-[4/5] overflow-hidden mb-8 bg-white border border-soft group-hover:border-accent transition duration-500">
                <img src="{{ asset($product->foto) }}"
                  class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                  alt="{{ $product->nama_produk }}">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition duration-500"></div>
              </a>
              <div class="text-center">
                <p class="text-[9px] uppercase tracking-widest text-accent font-bold mb-3">
                  {{ __($product->kategori->nama_kategori) }}
                </p>
                <h3 class="text-xl font-bold text-muted mb-3 group-hover:text-accent transition duration-300">
                  <a href="{{ route('products.show', $product->nama_produk) }}">{{ $product->nama_produk }}</a>
                </h3>
                <div class="w-8 h-px bg-soft mx-auto mb-4 group-hover:bg-accent transition duration-300"></div>
                <p class="text-sm font-display italic text-muted-light">
                  Rp {{ number_format($product->harga, 0, ',', '.') }}
                </p>
              </div>
            </div>
          @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-32">
          <div class="flex justify-center">
            {{ $products->appends(request()->query())->links() }}
          </div>
        </div>
      @else
        <div class="text-center py-32">
          <h3 class="text-xl font-bold text-muted mb-4">{{ __('No arrangements found') }}</h3>
          <p class="text-muted-light text-sm mb-12 italic">{{ __('Perhaps try a different collection?') }}</p>
          <a href="{{ route('products') }}" class="btn-minimal-solid">{{ __('Reset Filters') }}</a>
        </div>
      @endif
    </div>
  </main>

  @push('scripts')
    <script>
      // Scroll Hints Logic for Products Page
      const indexScroll = document.getElementById('index-category-scroll');
      const indexLeft = document.getElementById('index-scroll-left');
      const indexRight = document.getElementById('index-scroll-right');

      if (indexScroll) {
        const toggleHints = (show) => {
          indexLeft.style.opacity = show ? '0.8' : '0';
          indexRight.style.opacity = show ? '0.8' : '0';
        };

        indexScroll.addEventListener('touchstart', () => toggleHints(true));
        indexScroll.addEventListener('touchend', () => toggleHints(false));
        indexScroll.addEventListener('scroll', () => {
          toggleHints(true);
          clearTimeout(window.indexScrollTimeout);
          window.indexScrollTimeout = setTimeout(() => toggleHints(false), 800);
        });
      }
    </script>
  @endpush
@endsection

@push('styles')
  <style>
    /* Styling for Laravel's standard pagination to match our theme */
    .pagination {
      display: flex;
      gap: 0.5rem;
    }

    .pagination>li>a,
    .pagination>li>span {
      @apply text-[10px] font-bold uppercase tracking-widest px-4 py-2 border border-soft text-muted hover:border-accent hover:text-accent transition duration-300 bg-white;
    }

    .pagination>.active>span {
      @apply bg-accent text-white border-accent;
    }

    .pagination>.disabled>span {
      @apply text-gray-300 pointer-events-none;
    }
  </style>
@endpush