<nav
  class="fixed w-full bg-white/90 backdrop-blur-md border-b border-border-light z-50 py-4 transition-all duration-300">
  <div class="max-w-container mx-auto px-6 flex justify-between items-center">
    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
      <span
        class="font-serif text-2xl font-bold text-muted group-hover:text-accent transition duration-300 tracking-tight">Bellisca
        Florist</span>
    </a>

    <div class="hidden md:flex gap-8 text-[11px] font-bold uppercase tracking-widest items-center">
      <a href="{{ route('home') }}" class="text-muted hover:text-accent transition">{{ __('Home') }}</a>
      <a href="{{ route('products') }}" class="text-muted hover:text-accent transition">{{ __('Products') }}</a>
      <a href="/#about" class="text-muted hover:text-accent transition">{{ __('About') }}</a>
      <a href="/#contact" class="text-muted hover:text-accent transition">{{ __('Contact') }}</a>

      <!-- Language Switcher -->
      <div class="flex items-center gap-3 border-l pl-6 border-border-light">
        <a href="{{ route('switch.language', 'id') }}"
          class="{{ app()->getLocale() == 'id' ? 'text-accent' : 'text-gray-300' }} hover:text-accent transition">ID</a>
        <a href="{{ route('switch.language', 'en') }}"
          class="{{ app()->getLocale() == 'en' ? 'text-accent' : 'text-gray-300' }} hover:text-accent transition">EN</a>
      </div>

      <div class="relative ml-4">
        <button onclick="toggleCartDropdown()" class="text-muted hover:text-accent transition relative group">
          <i class="fas fa-shopping-bag text-lg"></i>
          <span
            class="cart-badge absolute -top-1.5 -right-2 bg-accent text-white text-[8px] border border-white w-4 h-4 flex items-center justify-center font-bold">0</span>
        </button>

        <!-- Cart Dropdown -->
        <div id="cartDropdown"
          class="hidden absolute right-0 mt-6 w-80 bg-white border border-soft shadow-xl z-50 animate-fadeIn">
          <div class="p-5 border-b border-soft">
            <h3 class="text-xs uppercase tracking-widest font-bold text-muted">{{ __('Your Selection') }}</h3>
          </div>
          <div id="cartItems" class="max-h-96 overflow-y-auto"></div>
          <div id="cartFooter" class="p-5 bg-bg-secondary border-t border-soft"></div>
        </div>
      </div>
    </div>

    <!-- Mobile Controls -->
    <div class="flex md:hidden items-center gap-6">
      <div class="relative">
        <button onclick="toggleCartDropdown()" class="text-muted hover:text-accent transition relative">
          <i class="fas fa-shopping-bag text-lg"></i>
          <span
            class="cart-badge absolute -top-1.5 -right-2 bg-accent text-white text-[8px] border border-white w-4 h-4 flex items-center justify-center font-bold">0</span>
        </button>
        <div id="cartDropdownMobile"
          class="hidden fixed left-1/2 -translate-x-1/2 top-20 w-[calc(100vw-2rem)] max-w-[360px] bg-white border border-soft shadow-2xl z-50">
          <div class="p-5 border-b border-soft">
            <h3 class="text-xs uppercase tracking-widest font-bold text-muted">{{ __('Your Selection') }}</h3>
          </div>
          <div id="cartItemsMobile" class="max-h-96 overflow-y-auto"></div>
          <div id="cartFooterMobile" class="p-5 bg-bg-secondary border-t border-soft"></div>
        </div>
      </div>
      <button onclick="toggleMobileMenu()" class="text-muted text-xl">
        <i class="fas fa-bars-staggered"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-soft">
    <div class="px-6 py-8 flex flex-col gap-5 text-[10px] font-bold uppercase tracking-widest">
      <a href="{{ route('home') }}" class="text-muted">{{ __('Home') }}</a>
      <a href="{{ route('products') }}" class="text-muted">{{ __('Products') }}</a>
      <a href="/#about" class="text-muted">{{ __('About') }}</a>
      <a href="/#contact" class="text-muted">{{ __('Contact') }}</a>
      <div class="flex gap-4 pt-4 border-t border-soft">
        <a href="{{ route('switch.language', 'id') }}"
          class="{{ app()->getLocale() == 'id' ? 'text-accent' : 'text-gray-300' }}">Bahasa</a>
        <a href="{{ route('switch.language', 'en') }}"
          class="{{ app()->getLocale() == 'en' ? 'text-accent' : 'text-gray-300' }}">English</a>
      </div>
    </div>
  </div>
</nav>

<script>
  function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('hidden');
  }
</script>