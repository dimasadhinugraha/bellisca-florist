<footer class="bg-bg-secondary text-muted py-24 border-t border-soft">
  <div class="max-w-container mx-auto px-6">
    <div class="grid md:grid-cols-4 gap-16 text-center md:text-left">
      <div class="md:col-span-2">
        <h3 class="font-serif text-3xl font-bold mb-8">Bellisca Florist</h3>
        <p class="text-muted-light text-sm max-w-sm leading-relaxed">
          {{ __('Elegance found in every petal. We are a boutique florist dedicated to creating timeless arrangements for those who appreciate the finer things in life.') }}
        </p>
      </div>
      <div>
        <h4 class="text-[10px] font-bold uppercase tracking-[0.2em] text-accent mb-8">{{ __('Navigation') }}</h4>
        <ul class="space-y-4 text-[11px] uppercase tracking-widest font-bold">
          <li><a href="{{ route('home') }}" class="hover:text-accent transition">{{ __('Home') }}</a></li>
          <li><a href="{{ route('products') }}" class="hover:text-accent transition">{{ __('Products') }}</a></li>
          <li><a href="/#about" class="hover:text-accent transition">{{ __('About Us') }}</a></li>
          <li><a href="/#contact" class="hover:text-accent transition">{{ __('Contact') }}</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-[10px] font-bold uppercase tracking-[0.2em] text-accent mb-8">{{ __('Social') }}</h4>
        <div class="flex justify-center md:justify-start gap-8 text-xl">
          <a href="#" class="hover:text-accent transition duration-300"><i class="fab fa-instagram"></i></a>
          <a href="#" class="hover:text-accent transition duration-300"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="hover:text-accent transition duration-300"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>
    </div>
    <div class="mt-24 pt-10 border-t border-soft flex flex-col md:flex-row justify-between items-center gap-6">
      <p class="text-[10px] uppercase tracking-[0.2em] text-muted-light">&copy; {{ date('Y') }} Bellisca Florist.
        {{ __('All Rights Reserved.') }}</p>
      <div class="flex gap-8 text-[10px] uppercase tracking-[0.2em] text-muted-light">
        <a href="#" class="hover:text-accent transition">{{ __('Privacy Policy') }}</a>
        <a href="#" class="hover:text-accent transition">{{ __('Terms of Service') }}</a>
      </div>
    </div>
  </div>
</footer>