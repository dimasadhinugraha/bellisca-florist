<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Bellisca Florist - Premium Flower Arrangements')</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/jpeg" href="{{ asset('image/logo.jpeg') }}">

  <script src="https://cdn.tailwindcss.com"></script>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Serif+Text&family=Playfair+Display:wght@400;600&family=Poppins:wght@300;400;500;600&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
            'border-light': '#e5e1da',
          },
          fontFamily: {
            serif: ['"Playfair Display"', 'serif'],
            display: ['"Playfair Display"', 'serif'],
            sans: ['Poppins', 'sans-serif'],
          },
          maxWidth: { container: '1280px' }
        }
      }
    }
  </script>

  <style>
    body {
      font-size: 0.9rem;
      line-height: 1.6;
    }

    h1,
    h2,
    h3,
    h4 {
      font-family: 'Playfair Display', serif;
      letter-spacing: -0.01em;
    }

    .btn-minimal {
      @apply px-8 py-3 rounded-none border-2 border-accent text-accent hover:bg-accent hover:text-white transition duration-300 uppercase tracking-widest text-[11px] font-bold;
    }

    .btn-minimal-solid {
      @apply px-8 py-3 rounded-none bg-accent text-white border-2 border-accent hover:bg-accent-dark hover:border-accent-dark transition duration-300 uppercase tracking-widest text-[11px] font-bold shadow-sm hover:shadow-md;
    }

    section {
      padding-top: 5rem;
      padding-bottom: 5rem;
    }

    .border-soft {
      border-color: #e5e1da;
    }

    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }

    .no-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    /* Image Protection */
    img {
      -webkit-user-drag: none;
      -khtml-user-drag: none;
      -moz-user-drag: none;
      -o-user-drag: none;
      user-drag: none;
      user-select: none;
      -webkit-user-select: none;
      -ms-user-select: none;
      pointer-events: none;
      /* Images are ghost elements, cannot be interactable */
    }

    /* Shield Overlay Class */
    .img-shield-overlay {
      position: absolute;
      inset: 0;
      z-index: 40;
      background: transparent;
      cursor: default;
    }
  </style>
  @stack('styles')
</head>

<body class="bg-bg-primary text-muted font-sans overflow-x-hidden">
  @include('layouts.navbar')

  <!-- Cart Added Notification -->
  <div id="cartNotification"
    class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-muted/60 backdrop-blur-sm">
    <div
      class="bg-white border border-soft shadow-2xl p-12 max-w-md mx-4 transform scale-95 transition-all duration-300"
      id="notificationContent">
      <div class="text-center">
        <div class="w-12 h-px bg-accent mx-auto mb-8"></div>
        <h3 class="text-3xl font-bold text-muted mb-4 tracking-tight">{{ __('Successfully Added!') }}</h3>
        <p class="text-sm text-muted-light italic mb-10 leading-relaxed" id="notificationMessage">
          {{ __('Product has been added to selection') }}
        </p>

        <div class="flex flex-col gap-4">
          <a href="/cart" class="btn-minimal-solid !py-4">
            {{ __('View Selection') }}
          </a>
          <button onclick="closeNotification()"
            class="text-[10px] uppercase tracking-widest font-bold text-muted-light hover:text-accent transition py-2">
            {{ __('Continue Shopping') }}
          </button>
        </div>
      </div>
    </div>
  </div>

  <main>
    @yield('content')
  </main>

  @include('layouts.footer')

  <script>
    window.addEventListener('scroll', () => {
      const nav = document.querySelector('nav');
      if (window.scrollY > 30) nav.classList.add('navbar-scrolled', 'shadow-lg');
      else nav.classList.remove('navbar-scrolled', 'shadow-lg');
    });

    // Cart Management
    function updateCartBadge() {
      const cart = JSON.parse(localStorage.getItem('cart') || '[]');
      const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
      const badges = document.querySelectorAll('.cart-badge');
      badges.forEach(badge => {
        badge.textContent = totalItems;
      });
    }

    function showCartNotification(message) {
      const notification = document.getElementById('cartNotification');
      const content = document.getElementById('notificationContent');
      const messageEl = document.getElementById('notificationMessage');

      messageEl.textContent = message;
      notification.classList.remove('hidden');

      setTimeout(() => {
        content.classList.remove('scale-95');
        content.classList.add('scale-100');
      }, 10);
    }

    function closeNotification() {
      const notification = document.getElementById('cartNotification');
      const content = document.getElementById('notificationContent');

      content.classList.remove('scale-100');
      content.classList.add('scale-95');

      setTimeout(() => {
        notification.classList.add('hidden');
      }, 300);
    }

    function toggleCartDropdown() {
      // Detect if mobile or desktop based on screen width
      const isMobile = window.innerWidth < 768; // md breakpoint
      const dropdown = isMobile ?
        document.getElementById('cartDropdownMobile') :
        document.getElementById('cartDropdown');

      const isHidden = dropdown.classList.contains('hidden');

      if (isHidden) {
        renderCart();
        dropdown.classList.remove('hidden');
      } else {
        dropdown.classList.add('hidden');
      }
    }

    function renderCart() {
      const cart = JSON.parse(localStorage.getItem('cart') || '[]');
      const cartItemsDesktop = document.getElementById('cartItems');
      const cartItemsMobile = document.getElementById('cartItemsMobile');
      const cartFooterDesktop = document.getElementById('cartFooter');
      const cartFooterMobile = document.getElementById('cartFooterMobile');

      if (cart.length === 0) {
        const emptyHTML = `
          <div class="p-12 text-center">
            <div class="w-12 h-px bg-accent/20 mx-auto mb-6"></div>
            <p class="text-[10px] uppercase tracking-[0.2em] font-bold text-muted-light mb-2">${'{{ __('Selection is empty') }}'}</p>
            <p class="text-[11px] text-muted-light italic italic">${'{{ __('Find your perfect blooms') }}'}</p>
          </div>
        `;
        if (cartItemsDesktop) cartItemsDesktop.innerHTML = emptyHTML;
        if (cartItemsMobile) cartItemsMobile.innerHTML = emptyHTML;
        if (cartFooterDesktop) cartFooterDesktop.innerHTML = '';
        if (cartFooterMobile) cartFooterMobile.innerHTML = '';
        return;
      }

      let itemsHTML = '<div class="divide-y">';
      let total = 0;

      cart.forEach((item, index) => {
        const subtotal = item.harga * item.quantity;
        total += subtotal;

        itemsHTML += `
          <div class="p-4 hover:bg-bg-secondary transition-colors duration-300">
            <div class="flex gap-4">
              <div class="w-20 h-20 bg-white border border-soft flex-shrink-0">
                <img src="${item.foto}" class="w-full h-full object-cover grayscale-[20%] group-hover:grayscale-0 transition duration-500" alt="${item.nama}">
              </div>
              <div class="flex-1 min-w-0 flex flex-col justify-between py-0.5">
                <div>
                  <h4 class="text-[11px] font-bold text-muted uppercase tracking-widest truncate mb-1">${item.nama}</h4>
                  <p class="text-accent font-display italic text-xs">Rp ${subtotal.toLocaleString('id-ID')}</p>
                </div>
                <div class="flex items-center gap-4">
                  <div class="flex items-center gap-3 border-b border-soft pb-1">
                    <button onclick="updateQuantity(${index}, -1)" class="text-muted-light hover:text-accent transition text-sm">-</button>
                    <span class="text-[10px] font-bold text-muted">${item.quantity}</span>
                    <button onclick="updateQuantity(${index}, 1)" class="text-muted-light hover:text-accent transition text-sm">+</button>
                  </div>
                  <button onclick="removeFromCart(${index})" class="text-[10px] font-bold uppercase tracking-widest text-muted-light hover:text-red-500 transition">
                    ${'{{ __('Remove') }}'}
                  </button>
                </div>
              </div>
            </div>
          </div>
        `;
      });
      itemsHTML += '</div>';

      const footerHTML = `
        <div class="space-y-4">
          <div class="flex justify-between items-baseline mb-6">
            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-muted-light">${'{{ __('Total') }}'}</span>
            <span class="text-lg font-display font-bold text-accent italic">Rp ${total.toLocaleString('id-ID')}</span>
          </div>
          <a href="/cart" class="btn-minimal-solid w-full block text-center !py-3 !text-[10px]">
             ${'{{ __('View Selection') }}'}
          </a>
          <button onclick="checkoutWhatsApp()" class="btn-minimal-solid w-full !bg-muted !border-muted !text-white hover:!bg-accent hover:!border-accent !py-3 !text-[10px]">
             ${'{{ __('Checkout Now') }}'}
          </button>
        </div>
      `;

      if (cartItemsDesktop) cartItemsDesktop.innerHTML = itemsHTML;
      if (cartItemsMobile) cartItemsMobile.innerHTML = itemsHTML;
      if (cartFooterDesktop) cartFooterDesktop.innerHTML = footerHTML;
      if (cartFooterMobile) cartFooterMobile.innerHTML = footerHTML;
    }

    function updateQuantity(index, change) {
      event.stopPropagation();
      const cart = JSON.parse(localStorage.getItem('cart') || '[]');
      cart[index].quantity += change;

      if (cart[index].quantity <= 0) {
        cart.splice(index, 1);
      }

      localStorage.setItem('cart', JSON.stringify(cart));
      updateCartBadge();
      renderCart();
    }

    function removeFromCart(index) {
      event.stopPropagation();
      const cart = JSON.parse(localStorage.getItem('cart') || '[]');
      cart.splice(index, 1);
      localStorage.setItem('cart', JSON.stringify(cart));
      updateCartBadge();
      renderCart();
    }

    function clearCart() {
      event.stopPropagation();
      if (confirm("{{ __('Are you sure you want to clear the cart?') }}")) {
        localStorage.setItem('cart', '[]');
        updateCartBadge();
        renderCart();
      }
    }

    function checkoutWhatsApp() {
      event.stopPropagation();
      const cart = JSON.parse(localStorage.getItem('cart') || '[]');
      if (cart.length === 0) {
        alert("{{ __('Shopping cart is still empty!') }}");
        return;
      }

      window.location.href = '/checkout';
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function (event) {
      const dropdown = document.getElementById('cartDropdown');
      const dropdownMobile = document.getElementById('cartDropdownMobile');
      const cartButtons = document.querySelectorAll('[onclick="toggleCartDropdown()"]');

      let clickedInside = false;
      cartButtons.forEach(btn => {
        if (btn.contains(event.target)) clickedInside = true;
      });

      if (dropdown && !dropdown.contains(event.target) && !clickedInside) {
        dropdown.classList.add('hidden');
      }
      if (dropdownMobile && !dropdownMobile.contains(event.target) && !clickedInside) {
        dropdownMobile.classList.add('hidden');
      }
    });

    document.addEventListener('DOMContentLoaded', () => {
      updateCartBadge();

      // Global Image Protection Strategy
      // 1. Disable Right Click Global
      document.addEventListener('contextmenu', function (e) {
        if (e.target.tagName === 'IMG' || e.target.classList.contains('img-shield-overlay')) e.preventDefault();
      }, false);

      // 2. Disable Dragging Global
      document.addEventListener('dragstart', function (e) {
        if (e.target.tagName === 'IMG' || e.target.classList.contains('img-shield-overlay')) e.preventDefault();
      }, false);

      // 3. Inject Transparent Shields onto Image Containers automatically
      document.querySelectorAll('img').forEach(img => {
        const parent = img.parentElement;
        // Apply shield to containers that likely hold meaningful content
        if (parent && (parent.classList.contains('relative') || window.getComputedStyle(parent).position === 'relative')) {
          const shield = document.createElement('div');
          shield.className = 'img-shield-overlay';
          parent.appendChild(shield);
        }
      });

      // Disable specific keyboard shortcuts for Inspect Element
      document.onkeydown = function (e) {
        if (e.keyCode == 123) return false; // F12
        if (e.ctrlKey && e.shiftKey && (e.keyCode == 'I'.charCodeAt(0) || e.keyCode == 'J'.charCodeAt(0) || e.keyCode == 'C'.charCodeAt(0))) return false;
        if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) return false; // View Source
      };
    });
  </script>
  @stack('scripts')
</body>

</html>