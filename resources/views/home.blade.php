@extends('layouts.app')

@section('title', 'Bellisca Florist - Home')

@section('content')
  <!-- Hero -->
  <section class="relative h-[85vh] flex items-center justify-center overflow-hidden bg-bg-secondary">
    <!-- Image Shield Container -->
    <div class="absolute inset-0 select-none pointer-events-none">
      <div class="absolute inset-0 bg-cover bg-center opacity-80 scale-105" 
           style="background-image: url('{{ asset('image/goto.webp') }}');">
      </div>
    </div>
    <!-- Transparent Overlay Shield (Catches Right-Clicks) -->
    <div class="absolute inset-0 z-[5] cursor-default" oncontextmenu="return false;"></div>
    
    <div class="absolute inset-0 bg-gradient-to-b from-transparent to-bg-primary/40 z-10 pointer-events-none"></div>
    <div class="relative z-20 text-center px-6 max-w-4xl">
      <h4 class="text-[10px] font-bold uppercase tracking-[0.4em] text-accent mb-6 animate-fadeIn">{{ __('Premium Floral Boutique') }}</h4>
      <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold mb-8 text-white leading-tight drop-shadow-sm">{{ __('Beautiful Moments Start Here') }}</h1>
      <div class="flex flex-col md:flex-row gap-4 justify-center items-center">
        <a href="{{ route('products') }}" class="btn-minimal-solid !px-12 !py-4 !bg-muted !border-muted !text-white hover:!bg-accent hover:!border-accent shadow-xl">{{ __('Explore Collection') }}</a>
      </div>
    </div>
  </section>

  <section class="py-10 bg-white border-b border-soft overflow-hidden">
    <div class="max-w-container mx-auto px-6 relative group">
      <!-- Scroll Indicators -->
      <div id="home-scroll-left" class="md:hidden absolute left-2 top-1/2 -translate-y-1/2 z-10 text-accent opacity-0 transition-opacity duration-300 pointer-events-none">
        <i class="fas fa-chevron-left animate-pulse"></i>
      </div>
      <div id="home-scroll-right" class="md:hidden absolute right-2 top-1/2 -translate-y-1/2 z-10 text-accent opacity-0 transition-opacity duration-300 pointer-events-none">
        <i class="fas fa-chevron-right animate-pulse"></i>
      </div>

      <div id="home-category-scroll" class="overflow-x-auto no-scrollbar scroll-smooth">
        <div class="flex items-center md:justify-center gap-x-12 text-[11px] font-bold uppercase tracking-widest whitespace-nowrap min-w-max pb-1">
          <a href="{{ route('products') }}"
            class="text-accent border-b-2 border-accent pb-1 transition">{{ __('All Collections') }}</a>
          @foreach($categories as $category)
            <a href="{{ route('products', ['kategori' => $category->nama_kategori]) }}"
              class="text-gray-400 hover:text-accent transition pb-1">{{ $category->nama_kategori }}</a>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- Products Showcase -->
  <section class="py-16 bg-bg-primary">
    <div class="max-w-container mx-auto px-6">
      <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
        <div class="max-w-xl">
          <h4 class="text-[10px] font-bold uppercase tracking-[0.3em] text-accent mb-4">{{ __('Selected for you') }}</h4>
          <h2 class="text-4xl font-bold text-muted">{{ __('Featured Arrangements') }}</h2>
        </div>
        <a href="{{ route('products') }}" class="text-[10px] font-bold uppercase tracking-widest text-accent border-b border-accent pb-1 hover:text-accent-dark transition">{{ __('View All Products') }}</a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
        @foreach($products->take(8) as $product)
          <div class="group">
            <a href="{{ route('products.show', $product->nama_produk) }}" class="block relative aspect-[4/5] overflow-hidden mb-6 bg-secondary">
              <img src="{{ asset($product->foto) }}"
                class="w-full h-full object-cover grayscale-[20%] group-hover:grayscale-0 group-hover:scale-105 transition duration-700"
                alt="{{ $product->nama_produk }}">
              <div class="absolute inset-0 bg-black/5 opacity-0 group-hover:opacity-100 transition duration-300"></div>
            </a>
            <div class="text-center">
              <p class="text-[9px] uppercase tracking-widest text-accent font-bold mb-2">{{ __($product->kategori->nama_kategori) }}</p>
              <h3 class="text-lg font-bold text-muted mb-2 group-hover:text-accent transition">
                <a href="{{ route('products.show', $product->nama_produk) }}">{{ $product->nama_produk }}</a>
              </h3>
              <p class="text-muted-light font-display italic">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
            </div>
          </div>
        @endforeach
      </div>

      @if($products->isEmpty())
        <div class="py-20 text-center">
          <p class="text-muted-light italic">{{ __('No products available at the moment.') }}</p>
        </div>
      @endif
    </div>
  </section>

  <!-- Philosophical Quote / Section -->
  <section class="py-24 bg-bg-secondary overflow-hidden">
    <div class="max-w-container mx-auto px-6 text-center">
      <div class="max-w-3xl mx-auto">
          <i class="fas fa-quote-left text-accent/20 text-5xl mb-8"></i>
          <h2 class="text-3xl md:text-4xl font-bold text-muted mb-10 leading-relaxed font-serif italic">
              "{{ __('Flowers are the music of the ground. From earth\'s lips spoken without sound.') }}"
          </h2>
          <div class="w-20 h-px bg-accent mx-auto mb-10"></div>
          <p class="text-[10px] uppercase tracking-[0.4em] text-accent font-bold">{{ __('Est. 2024') }}</p>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="py-24 bg-white">
    <div class="max-w-container mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-24 items-center">
            <div class="relative">
                <div class="aspect-[4/5] overflow-hidden">
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/08c19845-7700-4638-91ff-56976eebf88e.png" 
                         class="w-full h-full object-cover grayscale-[30%] hover:grayscale-0 transition duration-700">
                </div>
                <div class="absolute -bottom-10 -right-10 w-64 h-80 border-soft border-8 hidden lg:block -z-10"></div>
            </div>
            <div>
                <h4 class="text-[10px] font-bold uppercase tracking-[0.3em] text-accent mb-6">{{ __('Our Story') }}</h4>
                <h2 class="text-5xl font-bold text-muted mb-8 leading-tight">{{ __('Crafted with Love & Passion') }}</h2>
                <p class="text-muted-light mb-10 leading-relaxed">
                    {{ __('At Bellisca Florist, every bloom tells a unique story. We believe that flowers are more than just gifts; they are expressions of emotions, memories, and connections. Our expert florists handcraft each arrangement with meticulous attention to detail.') }}
                </p>
                <div class="grid grid-cols-2 gap-10 mb-12">
                    <div>
                        <h5 class="text-xs uppercase tracking-widest font-bold text-muted mb-3">{{ __('Freshness') }}</h5>
                        <p class="text-xs text-muted-light">{{ __('Premium flowers handpicked daily from the finest local growers.') }}</p>
                    </div>
                    <div>
                        <h5 class="text-xs uppercase tracking-widest font-bold text-muted mb-3">{{ __('Artistry') }}</h5>
                        <p class="text-xs text-muted-light">{{ __('Each arrangement is an original piece of floral art.') }}</p>
                    </div>
                </div>
                <a href="{{ route('products') }}" class="btn-minimal-solid">{{ __('Discover More') }}</a>
            </div>
        </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="py-24 bg-bg-secondary">
    <div class="max-w-container mx-auto px-6">
      <div class="text-center mb-20">
        <h4 class="text-[10px] font-bold uppercase tracking-[0.3em] text-accent mb-4">{{ __('Testimonials') }}</h4>
        <h2 class="text-4xl font-bold text-muted">{{ __('What Our Customers Say') }}</h2>
      </div>

      <div class="grid md:grid-cols-3 gap-16">
        @php
            $testimonials = [
                ['Sarah Johnson', 'Absolutely stunning bouquet! The flowers were fresh and the arrangement was beyond my expectations.', 'Bloom Box'],
                ['Michael Chen', 'Professional service and beautiful flowers. The delivery was perfectly on time for our anniversary.', 'Fresh Flowers'],
                ['Amanda Putri', 'Ordered in the morning and received in the afternoon. Amazing quality and fast service.', 'Rose Bouquet']
            ];
        @endphp
        @foreach($testimonials as $t)
            <div class="text-center">
                <div class="flex justify-center gap-1 mb-6 text-[10px] text-accent">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-muted-light italic mb-8 leading-relaxed">"{{ __($t[1]) }}"</p>
                <h5 class="text-xs font-bold uppercase tracking-widest text-muted">{{ $t[0] }}</h5>
                <p class="text-[9px] uppercase tracking-widest text-accent mt-2">{{ __($t[2]) }}</p>
            </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="py-24 bg-white">
    <div class="max-w-container mx-auto px-6">
      <div class="grid md:grid-cols-2 gap-24">
        <div>
          <h4 class="text-[10px] font-bold uppercase tracking-[0.3em] text-accent mb-6">{{ __('Contact Us') }}</h4>
          <h2 class="text-5xl font-bold text-muted mb-8 leading-tight">{{ __('Let\'s Talk About Flowers') }}</h2>
          <p class="text-muted-light mb-12 max-w-sm">{{ __('Have a special request or want to learn more about our services? Reach out to us, we\'d love to hear from you.') }}</p>
          
          <div class="space-y-8">
            <div class="flex items-start gap-6">
                <div class="w-10 h-10 border border-soft flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-map-marker-alt text-accent"></i>
                </div>
                <div>
                    <h5 class="text-[10px] font-bold uppercase tracking-widest text-muted mb-2">{{ __('Visit Us') }}</h5>
                    <p class="text-sm text-muted-light">Rawa Belong, Jakarta Barat, Indonesia</p>
                </div>
            </div>
            <div class="flex items-start gap-6">
                <div class="w-10 h-10 border border-soft flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-phone-alt text-accent"></i>
                </div>
                <div>
                    <h5 class="text-[10px] font-bold uppercase tracking-widest text-muted mb-2">{{ __('Call Us') }}</h5>
                    <p class="text-sm text-muted-light">+628 9524810752</p>
                </div>
            </div>
          </div>
        </div>
        
        <div class="bg-bg-secondary p-12">
            <form id="contactForm" class="space-y-8">
              <div id="successMessage" class="hidden p-4 bg-accent/10 text-accent text-xs font-bold uppercase tracking-widest text-center">
                {{ __('Message sent successfully') }}
              </div>
              <div>
                  <label class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Full Name') }}</label>
                  <input type="text" id="name" name="name" required class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition">
              </div>
              <div>
                  <label class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Email Address') }}</label>
                  <input type="email" id="email" name="email" required class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition">
              </div>
              <div>
                  <label class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Your Message') }}</label>
                  <textarea id="message" name="message" rows="4" required class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition resize-none"></textarea>
              </div>
              <button type="submit" class="btn-minimal-solid w-full">
                <span id="btnText">{{ __('Send Message') }}</span>
              </button>
            </form>
        </div>
      </div>
    </div>
  </section>

  <script>
    // Scroll Hints Logic
    const homeScroll = document.getElementById('home-category-scroll');
    const homeLeft = document.getElementById('home-scroll-left');
    const homeRight = document.getElementById('home-scroll-right');

    if (homeScroll) {
      const toggleHints = (show) => {
        homeLeft.style.opacity = show ? '0.8' : '0';
        homeRight.style.opacity = show ? '0.8' : '0';
      };

      homeScroll.addEventListener('touchstart', () => toggleHints(true));
      homeScroll.addEventListener('touchend', () => toggleHints(false));
      homeScroll.addEventListener('scroll', () => {
        toggleHints(true);
        clearTimeout(window.scrollTimeout);
        window.scrollTimeout = setTimeout(() => toggleHints(false), 800);
      });
    }

    document.getElementById('contactForm')?.addEventListener('submit', async function (e) {
      e.preventDefault();
      const btnText = document.getElementById('btnText');
      const successMsg = document.getElementById('successMessage');
      
      btnText.textContent = "{{ __('Sending...') }}";
      
      const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        message: document.getElementById('message').value
      };

      try {
        const response = await fetch('/contact', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify(formData)
        });

        const data = await response.json();
        if (data.success) {
          successMsg.classList.remove('hidden');
          this.reset();
          setTimeout(() => successMsg.classList.add('hidden'), 5000);
        }
      } catch (error) {
        console.error('Error:', error);
      } finally {
        btnText.textContent = "{{ __('Send Message') }}";
      }
    });
  </script>
@endsection