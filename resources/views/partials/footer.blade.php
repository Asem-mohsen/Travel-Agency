<footer class="bg-ink pt-20 pb-10 text-paper/80">
    <div class="wrap">
        <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1fr_1.4fr]">
            <div>
                <a href="{{ lroute('home') }}" class="display inline-flex items-center gap-3 text-[36px] text-paper no-underline">
                    @unless ($site->logoUrl())<x-brand-mark size="44" />@endunless
                    {{ $site->name() }}
                </a>
                <p class="mt-4 max-w-xs text-[15px]">{{ $site->brand->tagline() }}</p>
                @if ($links = $site->social->links())
                    <ul class="mt-6 flex gap-2" aria-label="{{ __('site.footer.social') }}">
                        @foreach ($links as $network => $url)
                            <li>
                                <a href="{{ $url }}" target="_blank" rel="noopener" class="grid size-11 place-items-center rounded-full border border-white/15 text-paper hover:border-gold" aria-label="{{ ucfirst($network) }}">
                                    <x-glyph :name="$network" size="18" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <nav aria-label="{{ __('site.footer.explore') }}">
                <h2 class="mb-4 text-xs font-medium tracking-[0.22em] text-gold uppercase">{{ __('site.footer.explore') }}</h2>
                <ul class="space-y-2.5 text-[15px]">
                    <li><a class="hover:text-paper" href="{{ lroute('trips.index') }}">{{ __('site.nav.trips') }}</a></li>
                    <li><a class="hover:text-paper" href="{{ lroute('activities.index') }}">{{ __('site.nav.activities') }}</a></li>
                    <li><a class="hover:text-paper" href="{{ lroute('plan.create') }}">{{ __('site.nav.plan') }}</a></li>
                    <li><a class="hover:text-paper" href="{{ lroute('about') }}">{{ __('site.nav.about') }}</a></li>
                    <li><a class="hover:text-paper" href="{{ lroute('reviews.index') }}">{{ __('site.nav.reviews') }}</a></li>
                    <li><a class="hover:text-paper" href="{{ lroute('contact') }}">{{ __('site.nav.contact') }}</a></li>
                </ul>
            </nav>

            <nav aria-label="{{ __('site.footer.destinations') }}">
                <h2 class="mb-4 text-xs font-medium tracking-[0.22em] text-gold uppercase">{{ __('site.footer.destinations') }}</h2>
                <ul class="space-y-2.5 text-[15px]">
                    @foreach ($site->destinations() as $destination)
                        <li><a class="hover:text-paper" href="{{ lroute('destinations.show', $destination) }}">{{ $destination->name }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div>
                <h2 class="mb-4 text-xs font-medium tracking-[0.22em] text-gold uppercase">{{ __('site.footer.contact') }}</h2>
                <ul class="space-y-2.5 text-[15px]">
                    <li><a class="hover:text-paper" href="tel:{{ preg_replace('/[^\d+]/', '', $site->contact->phone) }}" dir="ltr">{{ $site->contact->phone }}</a></li>
                    <li><a class="hover:text-paper" href="{{ $site->contact->whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp <span dir="ltr">{{ $site->contact->whatsapp }}</span></a></li>
                    <li><a class="hover:text-paper" href="mailto:{{ $site->contact->email }}">{{ $site->contact->email }}</a></li>
                    <li class="text-paper/60">{{ $site->contact->address() }}</li>
                </ul>

                @include('partials.newsletter')
            </div>
        </div>

        <div class="mt-16 flex flex-col gap-4 border-t border-white/10 pt-8 text-sm text-paper/60 md:flex-row md:items-center md:justify-between">
            <p>© {{ now()->year }} {{ $site->name() }}. {{ __('site.footer.rights') }}
                @if ($site->brand->licence_number)
                    · {{ __('site.footer.licence', ['number' => $site->brand->licence_number]) }}
                @endif
            </p>
            <ul class="flex gap-6">
                <li><a class="hover:text-paper" href="{{ lroute('privacy') }}">{{ __('site.footer.privacy') }}</a></li>
                <li><a class="hover:text-paper" href="{{ lroute('terms') }}">{{ __('site.footer.terms') }}</a></li>
            </ul>
        </div>
    </div>
</footer>
