@extends('layouts.app')

@section('title', 'Checkout - Bellisca Florist')

@section('content')
  <!-- Header -->
  <section class="!pt-20 pb-4 bg-bg-primary">
    <div class="max-w-container mx-auto px-4 md:px-6">
      <nav class="flex gap-3 text-[10px] font-bold uppercase tracking-widest text-muted-light mb-8">
        <a href="{{ route('home') }}" class="hover:text-accent transition">{{ __('Home') }}</a>
        <span class="text-accent/30">/</span>
        <a href="{{ route('cart') }}" class="hover:text-accent transition">{{ __('Selection') }}</a>
        <span class="text-accent/30">/</span>
        <span class="text-accent">{{ __('Checkout') }}</span>
      </nav>
      <h1 class="text-3xl md:text-4xl font-bold text-muted">{{ __('Checkout') }}</h1>
    </div>
  </section>

  <!-- Checkout Section -->
  <section class="!pt-0 pb-32 bg-bg-primary">
    <div class="max-w-container mx-auto px-4 md:px-6">
      <div class="grid lg:grid-cols-12 gap-10 lg:gap-16">

        <!-- Checkout Form -->
        <div class="lg:col-span-7 space-y-8">

          <!-- Buyer Information -->
          <section>
            <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-accent mb-6 pb-4 border-b border-soft">
              01. {{ __('Your Details') }}
            </h3>
            <div class="grid md:grid-cols-2 gap-8">
              <div class="col-span-2">
                <label class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Full Name') }}
                  *</label>
                <input type="text" id="buyerName" required
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition placeholder-gray-300"
                  placeholder="{{ __('e.g. Jane Doe') }}">
              </div>
              <div>
                <label
                  class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Phone Number') }}
                  *</label>
                <input type="tel" id="buyerPhone" required
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition placeholder-gray-300"
                  placeholder="{{ __('e.g. 0812...') }}">
              </div>
              <div>
                <label
                  class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Email Address') }}
                  *</label>
                <input type="email" id="buyerEmail" required
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition placeholder-gray-300"
                  placeholder="{{ __('e.g. jane@example.com') }}">
              </div>
              <div class="col-span-2">
                <label class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Province') }}
                  *</label>
                <select id="buyerProvince" onchange="loadRegencies('buyer')"
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition appearance-none cursor-pointer">
                  <option value="">{{ __('Select Province') }}</option>
                </select>
              </div>
              <div>
                <label class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('City') }}
                  *</label>
                <select id="buyerRegency" onchange="loadDistricts('buyer')"
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition appearance-none cursor-pointer">
                  <option value="">{{ __('Select City') }}</option>
                </select>
              </div>
              <div>
                <label class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('District') }}
                  *</label>
                <select id="buyerDistrict" onchange="loadVillages('buyer')"
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition appearance-none cursor-pointer">
                  <option value="">{{ __('Select District') }}</option>
                </select>
              </div>
              <div>
                <label class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Village') }}
                  *</label>
                <select id="buyerVillage"
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition appearance-none cursor-pointer">
                  <option value="">{{ __('Select Village') }}</option>
                </select>
              </div>
              <div>
                <label
                  class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Postal Code') }}
                  *</label>
                <input type="text" id="buyerPostalCode" required
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition placeholder-gray-300"
                  placeholder="{{ __('e.g. 11460') }}">
              </div>
              <div class="col-span-2">
                <label
                  class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Full Address') }}
                  *</label>
                <textarea id="buyerAddress" rows="2" required
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition resize-none placeholder-gray-300"
                  placeholder="{{ __('Street, house number, apartment...') }}"></textarea>
              </div>
            </div>
          </section>

          <!-- Recipient Information -->
          <section>
            <div class="flex justify-between items-baseline mb-6 pb-4 border-b border-soft">
              <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-accent">
                02. {{ __('Delivery Details') }}
              </h3>
              <label class="flex items-center gap-3 cursor-pointer group">
                <input type="checkbox" id="sameAsBuyer" onchange="toggleRecipient()"
                  class="w-4 h-4 border-soft text-accent focus:ring-accent accent-accent">
                <span
                  class="text-[10px] font-bold uppercase tracking-widest text-muted-light group-hover:text-accent transition">{{ __('Same as my details') }}</span>
              </label>
            </div>

            <div id="recipientForm" class="grid md:grid-cols-2 gap-8 transition-opacity duration-500">
              <div class="col-span-2">
                <label
                  class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Recipient Name') }}
                  *</label>
                <input type="text" id="recipientName" required
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition placeholder-gray-300">
              </div>
              <div class="col-span-2">
                <label
                  class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Recipient Phone') }}
                  *</label>
                <input type="tel" id="recipientPhone" required
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition placeholder-gray-300">
              </div>
              <div class="col-span-2">
                <label class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Province') }}
                  *</label>
                <select id="recipientProvince" onchange="loadRegencies('recipient')"
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition appearance-none cursor-pointer">
                  <option value="">{{ __('Select Province') }}</option>
                </select>
              </div>
              <div>
                <label class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('City') }}
                  *</label>
                <select id="recipientRegency" onchange="loadDistricts('recipient')"
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition appearance-none cursor-pointer">
                  <option value="">{{ __('Select City') }}</option>
                </select>
              </div>
              <div>
                <label class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('District') }}
                  *</label>
                <select id="recipientDistrict" onchange="loadVillages('recipient')"
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition appearance-none cursor-pointer">
                  <option value="">{{ __('Select District') }}</option>
                </select>
              </div>
              <div>
                <label class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Village') }}
                  *</label>
                <select id="recipientVillage"
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition appearance-none cursor-pointer">
                  <option value="">{{ __('Select Village') }}</option>
                </select>
              </div>
              <div>
                <label
                  class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Postal Code') }}
                  *</label>
                <input type="text" id="recipientPostalCode" required
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition placeholder-gray-300">
              </div>
              <div class="col-span-2">
                <label
                  class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Shipping Address') }}
                  *</label>
                <textarea id="recipientAddress" rows="2" required
                  class="w-full bg-transparent border-b border-soft focus:border-accent outline-none py-2 text-sm text-muted transition resize-none placeholder-gray-300"></textarea>
              </div>
            </div>
          </section>

          <!-- Additional Notes -->
          <section>
            <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-accent mb-6 pb-4 border-b border-soft">
              03. {{ __('Special Requests') }}
            </h3>
            <div>
              <label
                class="text-[9px] uppercase tracking-widest font-bold text-accent mb-3 block">{{ __('Notes (Optional)') }}</label>
              <textarea id="orderNotes" rows="3"
                class="w-full bg-transparent border border-soft focus:border-accent outline-none p-4 text-sm text-muted transition resize-none placeholder-gray-300"
                placeholder="{{ __('Card messages, delivery instructions, color preferences...') }}"></textarea>
            </div>
          </section>
        </div>

        <!-- Sidebar Summary -->
        <div class="lg:col-span-5">
          <div class="bg-bg-secondary p-6 md:p-8 lg:sticky lg:top-32 border border-soft">
            <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-accent mb-10 pb-4 border-b border-soft">
              {{ __('Order Review') }}
            </h3>

            <div id="checkoutItems" class="space-y-8 mb-12 max-h-[400px] overflow-y-auto pr-2">
              <!-- Items will be inserted here -->
            </div>

            <div class="space-y-6 mb-12 pt-8 border-t border-soft">
              <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest gap-4">
                <span class="text-muted-light">{{ __('Subtotal') }}</span>
                <span class="text-muted text-right" id="subtotal">Rp 0</span>
              </div>
              <div class="flex justify-between text-[10px] font-bold uppercase tracking-widest gap-4">
                <span class="text-muted-light">{{ __('Shipping') }}</span>
                <span
                  class="text-accent italic font-normal tracking-normal lowercase text-right">{{ __('Will be calculated by admin') }}</span>
              </div>
              <div class="pt-8 border-t border-soft flex justify-between items-baseline gap-4">
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-accent">{{ __('Items Total') }}</span>
                <span class="text-2xl md:text-3xl font-display font-bold text-muted italic text-right" id="total">Rp
                  0</span>
              </div>
            </div>

            <div class="bg-white/50 p-6 mb-12 border border-soft italic text-[11px] text-muted-light leading-relaxed">
              <i class="fas fa-info-circle text-accent mr-2"></i>
              {{ __('Your order will be reviewed by our team. We will calculate the shipping cost and send a secure payment link to your email.') }}
            </div>

            <div class="space-y-4">
              <button onclick="processPayment(event)" class="btn-minimal-solid w-full !py-5">
                <span id="btnText">{{ __('Confirm Selection') }}</span>
              </button>
              <a href="{{ route('cart') }}"
                class="text-[9px] uppercase tracking-widest font-bold text-muted-light hover:text-accent transition block mx-auto py-2 text-center">
                {{ __('Return to Selection') }}
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Notification Modals -->
  <div id="validationModal"
    class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-muted/60 backdrop-blur-sm">
    <div class="bg-white p-12 max-w-md mx-4 text-center border border-soft">
      <h3 class="text-xs uppercase tracking-[0.2em] font-bold text-accent mb-6">{{ __('Please Review') }}</h3>
      <p class="text-sm text-muted-light mb-10 leading-relaxed italic" id="validationMessage"></p>
      <button onclick="closeValidationModal()" class="btn-minimal-solid w-full">{{ __('Return to form') }}</button>
    </div>
  </div>

  <div id="successModal"
    class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-muted/60 backdrop-blur-sm">
    <div class="bg-white p-16 max-w-xl mx-4 text-center border border-soft">
      <div class="w-12 h-px bg-accent mx-auto mb-10"></div>
      <h3 class="text-4xl font-bold text-muted mb-8">{{ __('Order Received') }}</h3>
      <div id="successMessage" class="text-sm text-muted-light mb-12 leading-relaxed italic"></div>
      <div class="flex flex-col md:flex-row gap-4">
        <a href="{{ route('home') }}" class="btn-minimal-solid flex-1">{{ __('Return Home') }}</a>
        <a href="{{ route('products') }}"
          class="btn-minimal-solid !bg-muted !border-muted !text-white hover:!bg-accent hover:!border-accent flex-1">{{ __('View Other Blooms') }}</a>
      </div>
    </div>
  </div>

  @push('scripts')
    <script>
      let isInitialized = false;

      async function initAddressLookup() {
        try {
          const response = await fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
          const provinces = await response.json();
          const options = provinces.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
          document.getElementById('buyerProvince').innerHTML += options;
          document.getElementById('recipientProvince').innerHTML += options;
          isInitialized = true;
        } catch (error) { console.error('Error:', error); }
      }

      async function loadRegencies(type) {
        const provinceId = document.getElementById(`${type}Province`).value;
        const regSelect = document.getElementById(`${type}Regency`);
        regSelect.innerHTML = '<option value="">{{ __('Loading...') }}</option>';
        if (!provinceId) return;
        const res = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/regencies/${provinceId}.json`);
        const data = await res.json();
        regSelect.innerHTML = '<option value="">{{ __('Select City') }}</option>' + data.map(r => `<option value="${r.id}">${r.name}</option>`).join('');
      }

      async function loadDistricts(type) {
        const regencyId = document.getElementById(`${type}Regency`).value;
        const distSelect = document.getElementById(`${type}District`);
        distSelect.innerHTML = '<option value="">{{ __('Loading...') }}</option>';
        if (!regencyId) return;
        const res = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/districts/${regencyId}.json`);
        const data = await res.json();
        distSelect.innerHTML = '<option value="">{{ __('Select District') }}</option>' + data.map(d => `<option value="${d.id}">${d.name}</option>`).join('');
      }

      async function loadVillages(type) {
        const distId = document.getElementById(`${type}District`).value;
        const villSelect = document.getElementById(`${type}Village`);
        villSelect.innerHTML = '<option value="">{{ __('Loading...') }}</option>';
        if (!distId) return;
        const res = await fetch(`https://www.emsifa.com/api-wilayah-indonesia/api/villages/${distId}.json`);
        const data = await res.json();
        villSelect.innerHTML = '<option value="">{{ __('Select Village') }}</option>' + data.map(v => `<option value="${v.name}">${v.name}</option>`).join('');
      }

      function renderCheckoutSummary() {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        if (cart.length === 0) { window.location.href = '{{ route('cart') }}'; return; }
        let html = ''; let total = 0;
        cart.forEach(item => {
          total += item.harga * item.quantity;
          html += `
                                                    <div class="flex gap-6 group">
                                                        <div class="w-16 h-16 bg-white border border-soft flex-shrink-0">
                                                            <img src="${item.foto}" class="w-full h-full object-cover grayscale-[20%] group-hover:grayscale-0 transition duration-500">
                                                        </div>
                                                        <div class="flex-1 min-w-0">
                                                            <h4 class="text-xs font-bold text-muted uppercase tracking-widest truncate mb-1">${item.nama}</h4>
                                                            <p class="text-[9px] text-muted-light font-bold uppercase tracking-widest">${item.quantity} × Rp ${item.harga.toLocaleString('id-ID')}</p>
                                                            <p class="text-[11px] text-accent font-display italic mt-2">Rp ${(item.harga * item.quantity).toLocaleString('id-ID')}</p>
                                                        </div>
                                                    </div>`;
        });
        document.getElementById('checkoutItems').innerHTML = html;
        document.getElementById('subtotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('total').textContent = 'Rp ' + total.toLocaleString('id-ID');
      }

      function toggleRecipient() {
        const same = document.getElementById('sameAsBuyer').checked;
        const form = document.getElementById('recipientForm');
        form.style.opacity = same ? '0.3' : '1';
        form.style.pointerEvents = same ? 'none' : 'auto';
      }

      async function processPayment(e) {
        const btn = e.currentTarget;
        const btnText = document.getElementById('btnText');

        // Basic validation
        const reqFields = ['buyerName', 'buyerPhone', 'buyerEmail', 'buyerAddress', 'buyerProvince', 'buyerRegency', 'buyerDistrict', 'buyerVillage'];
        for (let id of reqFields) {
          if (!document.getElementById(id).value) {
            showValidationModal("{{ __('Please complete all required fields mark with (*)') }}");
            return;
          }
        }

        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        btn.disabled = true;
        btnText.textContent = "{{ __('Processing...') }}";

        const formData = {
          buyer_name: document.getElementById('buyerName').value,
          buyer_phone: document.getElementById('buyerPhone').value,
          buyer_email: document.getElementById('buyerEmail').value,
          recipient_name: document.getElementById('sameAsBuyer').checked ? document.getElementById('buyerName').value : document.getElementById('recipientName').value,
          recipient_phone: document.getElementById('sameAsBuyer').checked ? document.getElementById('buyerPhone').value : document.getElementById('recipientPhone').value,
          recipient_address: document.getElementById('sameAsBuyer').checked ? document.getElementById('buyerAddress').value : document.getElementById('recipientAddress').value,
          order_notes: document.getElementById('orderNotes').value,
          cart: cart,
          total_amount: cart.reduce((s, i) => s + (i.harga * i.quantity), 0)
        };

        try {
          const res = await fetch('{{ route('payment.create') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify(formData)
          });
          const data = await res.json();
          if (data.success) {
            localStorage.setItem('cart', '[]');
            const successMsg = document.getElementById('successMessage');
            successMsg.innerHTML = `{{ __('Your order') }} <strong>${data.order_id}</strong> {{ __('has been successfully submitted. We will review your delivery address and send a confirmation email with a payment link shortly.') }}`;
            document.getElementById('successModal').classList.remove('hidden');
          } else {
            alert(data.message);
          }
        } catch (err) {
          console.error(err);
        } finally {
          btn.disabled = false;
          btnText.textContent = "{{ __('Confirm Selection') }}";
        }
      }

      function showValidationModal(m) {
        document.getElementById('validationMessage').textContent = m;
        document.getElementById('validationModal').classList.remove('hidden');
      }

      function closeValidationModal() {
        document.getElementById('validationModal').classList.add('hidden');
      }

      document.addEventListener('DOMContentLoaded', () => {
        initAddressLookup();
        renderCheckoutSummary();
      });
    </script>
  @endpush
@endsection