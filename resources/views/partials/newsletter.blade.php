<div class="mt-8">
    <h3 class="mb-2 text-sm font-medium text-paper">{{ __('site.newsletter.title') }}</h3>
    @if (session('newsletter'))
        <p class="text-sm text-gold" role="status">{{ session('newsletter') }}</p>
    @else
        <form method="POST" action="{{ lroute('newsletter.store') }}" class="flex gap-2" x-data="sendingForm" @submit="submit" novalidate>
            @csrf
            <x-honeypot />
            <label for="newsletter-email" class="sr-only">{{ __('site.fields.email') }}</label>
            <input id="newsletter-email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}"
                   placeholder="{{ __('site.newsletter.placeholder') }}"
                   class="min-h-12 min-w-0 flex-1 rounded-full border border-white/20 bg-white/5 px-5 text-[15px] text-paper placeholder:text-paper/40 focus:border-gold focus:outline-none"
                   @error('email', 'newsletter') aria-invalid="true" aria-describedby="newsletter-error" @enderror>
            <button class="btn btn-gold min-h-12 px-5" :disabled="sending">{{ __('site.newsletter.button') }}</button>
        </form>
        @error('email', 'newsletter')
            <p id="newsletter-error" class="mt-2 text-sm text-[#f3a59f]">{{ $message }}</p>
        @enderror
        <p class="mt-2 text-xs text-paper/50">{{ __('site.newsletter.note') }}</p>
    @endif
</div>
