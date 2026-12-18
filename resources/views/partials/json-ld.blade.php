@php($jsonLd = \App\Support\JsonLd::forCurrentRoute($faqs ?? null, $seo ?? null, $general ?? null))
@if ($jsonLd)
<script type="application/ld+json">{!! $jsonLd !!}</script>
@endif