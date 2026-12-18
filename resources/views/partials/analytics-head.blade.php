{{--
    Google tag with Consent Mode v2. Everything starts denied worldwide; the cookie banner
    (partials.analytics) grants it, and the choice is restored here on later pages.
    Before consent Google only receives cookieless pings, so ad clicks are still modelled.
    With a Tag Manager ID set, GTM loads and receives the same dataLayer events; without
    one, gtag.js sends them to GA4 directly.
--}}
@php
    $gaId = $site->seo->google_analytics_id;
    $gtmId = $site->seo->google_tag_manager_id ?? null;
    $analyticsEvents = \App\Support\AnalyticsEvents::forPage($trip ?? $activity ?? null);
    $baseParams = array_filter([
        'site_language' => app()->getLocale(),
        // Signed-in staff are tagged so GA's Internal Traffic filter can drop them.
        'traffic_type' => auth()->check() ? 'internal' : null,
    ]);
@endphp
@if (($gaId || $gtmId) && app()->isProduction())
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    gtag('consent', 'default', { ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied', wait_for_update: 500 });
    gtag('set', 'ads_data_redaction', true);
    gtag('set', 'url_passthrough', true);

    window.setAnalyticsConsent = function (granted) {
        const value = granted ? 'granted' : 'denied';
        gtag('consent', 'update', { ad_storage: value, ad_user_data: value, ad_personalization: value, analytics_storage: value });
        if (window.dataLayer) dataLayer.push({ event: granted ? 'consent_granted' : 'consent_denied' });
    };
    try { if (localStorage.getItem('analytics-consent') === 'yes') window.setAnalyticsConsent(true); } catch (e) {}

    @if ($gtmId)
        dataLayer.push(@json($baseParams));
        window.trackEvent = function (name, params, email) {
            const data = Object.assign({ event: name }, params || {});
            if (params && params.items) dataLayer.push({ ecommerce: null });
            if (email) data.user_data = { email: email };
            dataLayer.push(data);
        };
    @else
        gtag('js', new Date());
        gtag('config', @json($gaId), @json((object) $baseParams));
        window.trackEvent = function (name, params, email) {
            if (email) gtag('set', 'user_data', { email: email });
            gtag('event', name, params || {});
        };
    @endif

    @foreach ($analyticsEvents as $e)
        trackEvent(@json($e['name']), @json((object) $e['params']), @json($e['email']));
    @endforeach

    // WhatsApp, phone and email links anywhere on the page.
    document.addEventListener('click', function (ev) {
        const a = ev.target.closest && ev.target.closest('a[href]');
        if (!a) return;
        const href = a.getAttribute('href') || '';
        const name = /wa\.me|whatsapp\.com/.test(href) ? 'whatsapp_click' : href.startsWith('tel:') ? 'phone_click' : href.startsWith('mailto:') ? 'email_click' : null;
        if (!name) return;
        const zone = a.closest('[data-track-location]');
        const where = zone ? zone.dataset.trackLocation : (a.closest('header') ? 'header' : a.closest('footer') ? 'footer' : 'page');
        trackEvent(name, { link_location: where });
    }, true);
</script>
@if ($gtmId)
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@json($gtmId));</script>
@else
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
@endif
@endif
