<title>{{ $seo['title'] }}</title>
@if(!empty($seo['description']))
  <meta name="description" content="{{ $seo['description'] }}">
@endif
@if(!empty($seo['keywords']))
  <meta name="keywords" content="{{ $seo['keywords'] }}">
@endif
<meta name="robots" content="{{ $seo['robots'] }}">
<link rel="canonical" href="{{ $seo['canonical'] }}">

<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ setting('site_name', 'CADD CITY') }}">
<meta property="og:title" content="{{ $seo['og_title'] }}">
@if(!empty($seo['og_description']))
  <meta property="og:description" content="{{ $seo['og_description'] }}">
@endif
<meta property="og:url" content="{{ $seo['canonical'] }}">
@if(!empty($seo['image']))
  <meta property="og:image" content="{{ $seo['image'] }}">
@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo['og_title'] }}">
@if(!empty($seo['og_description']))
  <meta name="twitter:description" content="{{ $seo['og_description'] }}">
@endif
@if(!empty($seo['image']))
  <meta name="twitter:image" content="{{ $seo['image'] }}">
@endif

<script type="application/ld+json">
{!! json_encode([
    '@'.'context' => 'https://schema.org',
    '@'.'type' => 'EducationalOrganization',
    'name' => setting('site_name', 'CADD CITY'),
    'url' => url('/'),
    'logo' => media(setting('logo')),
    'telephone' => setting('phone_mobile'),
    'address' => [
        '@'.'type' => 'PostalAddress',
        'streetAddress' => setting('address_full'),
        'addressLocality' => 'Kumbakonam',
        'addressRegion' => 'Tamil Nadu',
        'postalCode' => '612001',
        'addressCountry' => 'IN',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@if(!empty($seo['schema']))
<script type="application/ld+json">{!! $seo['schema'] !!}</script>
@endif
