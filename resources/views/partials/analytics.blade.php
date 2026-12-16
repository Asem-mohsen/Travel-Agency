{{-- Google Analytics loads only after the visitor accepts analytics cookies. Nothing is set before that. --}}
@if ($site->seo->google_analytics_id && app()->isProduction())
    <div x-data="{ choice: localStorage.getItem('analytics-consent') }" x-init="if (choice === 'yes') window.loadAnalytics()">
        <div x-cloak x-show="choice === null" class="fixed inset-x-4 bottom-4 z-50 mx-auto max-w-xl rounded-2xl border border-line bg-white p-5 shadow-xl md:inset-x-auto md:start-6" role="dialog" aria-live="polite" aria-label="{{ __('site.cookies.title') }}">
            <p class="text-sm">{{ __('site.cookies.text') }} <a href="{{ lroute('privacy') }}" class="link-underline">{{ __('site.footer.privacy') }}</a></p>
            <div class="mt-4 flex gap-3">
                <button type="button" class="btn btn-dark min-h-11 px-5 text-sm" @click="localStorage.setItem('analytics-consent', 'yes'); choice = 'yes'; window.loadAnalytics()">{{ __('site.cookies.accept') }}</button>
                <button type="button" class="btn btn-line min-h-11 px-5 text-sm" @click="localStorage.setItem('analytics-consent', 'no'); choice = 'no'">{{ __('site.cookies.decline') }}</button>
            </div>
        </div>
    </div>
    <script>
        window.loadAnalytics = function () {
            if (window.gtag) return;
            const s = document.createElement('script');
            s.async = true;
            s.src = 'https://www.googletagmanager.com/gtag/js?id={{ $site->seo->google_analytics_id }}';
            document.head.appendChild(s);
            window.dataLayer = window.dataLayer || [];
            window.gtag = function () { dataLayer.push(arguments); };
            gtag('js', new Date());
            gtag('config', '{{ $site->seo->google_analytics_id }}', { anonymize_ip: true });
        };
    </script>
@endif
