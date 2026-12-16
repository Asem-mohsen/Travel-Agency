@php
    $org = [
        '@context' => 'https://schema.org',
        '@type' => 'TravelAgency',
        'name' => $site->name(),
        'url' => url('/'),
        'telephone' => $site->contact->phone,
        'email' => $site->contact->email,
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => $site->contact->address(), 'addressCountry' => 'EG'],
        'sameAs' => array_values($site->social->links()),
    ];
    if ($site->logoUrl()) {
        $org['logo'] = $site->logoUrl();
    }
@endphp
<script type="application/ld+json">{!! json_encode($org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
