{{-- Cookie banner. The tag and Consent Mode defaults live in partials.analytics-head; this only records the visitor's choice. --}}
@if (($site->seo->google_analytics_id || $site->seo->google_tag_manager_id) && app()->isProduction())
    <div x-data="{ choice: localStorage.getItem('analytics-consent') }">
        <div x-cloak x-show="choice === null" class="fixed inset-x-4 bottom-4 z-50 mx-auto max-w-xl rounded-2xl border border-line bg-white p-5 shadow-xl md:inset-x-auto md:start-6" role="dialog" aria-live="polite" aria-label="{{ __('site.cookies.title') }}">
            <p class="text-sm">{{ __('site.cookies.text') }} <a href="{{ lroute('privacy') }}" class="link-underline">{{ __('site.footer.privacy') }}</a></p>
            <div class="mt-4 flex gap-3">
                <button type="button" class="btn btn-dark min-h-11 px-5 text-sm" @click="localStorage.setItem('analytics-consent', 'yes'); choice = 'yes'; window.setAnalyticsConsent && window.setAnalyticsConsent(true)">{{ __('site.cookies.accept') }}</button>
                <button type="button" class="btn btn-line min-h-11 px-5 text-sm" @click="localStorage.setItem('analytics-consent', 'no'); choice = 'no'; window.setAnalyticsConsent && window.setAnalyticsConsent(false)">{{ __('site.cookies.decline') }}</button>
            </div>
        </div>
    </div>
@endif
