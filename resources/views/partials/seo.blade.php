{{--
    resources/views/partials/seo.blade.php

    Included inside <head> of layouts.app.
    $seo = SeoPage row for the current route (or null), shared by a View composer.

    Priority:
      1. Pages that define @section('title') / @section('meta')
         (blog-detail, career-detail) keep full control of their own tags.
      2. Everything else uses the seo_pages row for the current route name.
      3. No row / inactive row => safe defaults.

    All absolute URLs are built from APP_URL (main domain), never from the
    current request host, so subdomain / demo hosts can't become canonical.
--}}
@php
    $seo       = $seo ?? null;
    $site      = config('app.name', 'Web Mingo');
    $hasTitle  = $__env->hasSection('title');
    $hasMeta   = $__env->hasSection('meta');

    $base      = rtrim(config('app.url'), '/');
    $baseHost  = parse_url($base, PHP_URL_HOST);

    // make "/images/x.jpg" absolute on the MAIN domain
    $abs = function ($path) use ($base) {
        if (!$path) return null;
        return \Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])
            ? $path
            : $base . '/' . ltrim($path, '/');
    };

    $title = filled($seo?->meta_title) ? $seo->meta_title : $site;
    $desc  = filled($seo?->meta_description) ? $seo->meta_description : null;

    // Canonical: admin value only if it is on the main domain, else main domain + current path
    $canonicalRaw = $seo?->canonical_url;
    $canonical = (filled($canonicalRaw) && parse_url($canonicalRaw, PHP_URL_HOST) === $baseHost)
        ? $canonicalRaw
        : $base . '/' . ltrim(request()->path(), '/');   // path only: drops ?query / ?page=

    $robots = filled($seo?->robots) ? $seo->robots : 'index, follow';

    $ogTitle = filled($seo?->og_title) ? $seo->og_title : $title;
    $ogDesc  = filled($seo?->og_description) ? $seo->og_description : $desc;
    $ogImage = $abs($seo?->og_image);

    $twTitle = filled($seo?->twitter_title) ? $seo->twitter_title : $ogTitle;
    $twDesc  = filled($seo?->twitter_description) ? $seo->twitter_description : $ogDesc;
    $twImage = $abs($seo?->twitter_image) ?: $ogImage;
@endphp

@if ($hasTitle)
    <title>@yield('title')</title>
@else
    <title>{{ $title }}</title>
@endif

@if ($hasMeta)
    @yield('meta')
@else
    @if ($desc)
        <meta name="description" content="{{ $desc }}" />
    @endif
    @if (!empty($seo?->meta_keywords))
        <meta name="keywords" content="{{ $seo->meta_keywords }}" />
    @endif
    <meta name="robots" content="{{ $robots }}" />
    <link rel="canonical" href="{{ $canonical }}" />

    {{-- Open Graph --}}
    <meta property="og:site_name" content="{{ $site }}" />
    <meta property="og:locale" content="en_IN" />
    <meta property="og:type" content="{{ $seo?->og_type ?: 'website' }}" />
    <meta property="og:title" content="{{ $ogTitle }}" />
    @if ($ogDesc)
        <meta property="og:description" content="{{ $ogDesc }}" />
    @endif
    <meta property="og:url" content="{{ $canonical }}" />
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}" />
    @endif

    {{-- Twitter / X --}}
    <meta name="twitter:card" content="{{ $seo?->twitter_card ?: 'summary_large_image' }}" />
    <meta name="twitter:title" content="{{ $twTitle }}" />
    @if ($twDesc)
        <meta name="twitter:description" content="{{ $twDesc }}" />
    @endif
    @if ($twImage)
        <meta name="twitter:image" content="{{ $twImage }}" />
    @endif

    {{-- Structured data (re-encoded so a stray </script> in the JSON can't break the page) --}}
    @if (!empty($seo?->schema_markup))
        @php $schema = json_decode($seo->schema_markup, true); @endphp
        @if ($schema)
            <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
        @endif
    @endif
@endif

{{-- Custom head scripts (analytics, verification, pixels) --}}
@if (!empty($seo?->scripts))
    {!! $seo->scripts !!}
@endif