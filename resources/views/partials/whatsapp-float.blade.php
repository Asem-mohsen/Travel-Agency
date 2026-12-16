<a href="{{ $site->contact->whatsappUrl(__('site.whatsapp.prefill')) }}" target="_blank" rel="noopener"
   class="fixed end-5 z-40 {{ View::hasSection('mobilebar') ? 'bottom-24 lg:bottom-5' : 'bottom-5' }} grid size-14 place-items-center rounded-full bg-[#1a7843] text-white shadow-[0_12px_30px_-10px_rgba(0,0,0,0.5)] transition hover:scale-105 print:hidden"
   aria-label="{{ __('site.whatsapp.label') }}">
    <x-glyph name="whatsapp" size="28" />
</a>
