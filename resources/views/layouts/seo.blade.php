{{-- Basic Meta --}}
<title>
    @yield('title', $seo['title'] ?? config('app.name'))
</title>

<meta name="description" content="@yield('description', $seo['description'] ?? '')">

<meta name="keywords" content="{{ implode(',', $seo['keywords'] ?? []) }}">

<meta name="robots" content="{{ $seo['robots'] ?? 'index, follow' }}">

<link rel="canonical" href="{{ $seo['canonical_url'] ?? url()->current() }}">

{{-- Open Graph --}}
<meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">

<meta property="og:title" content="@yield('title', $seo['og_title'] ?? $seo['title'] ?? config('app.name'))">

<meta property="og:description" content="@yield('description', $seo['og_description'] ?? $seo['description'] ?? '')">

<meta property="og:image" content="{{ $seo['og_image'] ?? '' }}">

<meta property="og:site_name" content="{{ $seo['og_site_name'] ?? config('app.name') }}">

{{-- Twitter Card --}}
<meta name="twitter:card" content="{{ $seo['twitter_card'] ?? 'summary_large_image' }}">

<meta name="twitter:title"
    content="@yield('title', $seo['twdefault: itter_title'] ?? $seo['title'] ?? config('app.name'))">

<meta name="twitter:description"
    content="@yield('description', $seo['twitter_description'] ?? $seo['description'] ?? '')">

<meta name="twitter:image" content="{{ $seo['twitter_image'] ?? $seo['og_image'] ?? '' }}">

{{-- Verification --}}
@if(!empty($seo['google_verification']))
    <meta name="google-site-verification" content="{{ $seo['google_verification'] }}">
@endif

@if(!empty($seo['bing_verification']))
    <meta name="msvalidate.01" content="{{ $seo['bing_verification'] }}">
@endif

{{-- Favicon --}}
@if(!empty($seo['favicon']))
    <link rel="icon" href="{{ $seo['favicon'] }}" type="image/x-icon">
@endif


<script type="application/ld+json">
{!! json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
