<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

class JsonLd
{
    public static function forCurrentRoute($faqs = null, $seo = null, $general = null): ?string
    {
        $routeName = Route::currentRouteName();
        $page = $routeName ? config("schema_pages.pages.{$routeName}") : null;

        if (!$page) {
            return null;
        }

        // Admin ne SEO page mein custom schema bhara hai -> wahi use hoga
        if ($seo && filled($seo->schema_markup) && json_decode($seo->schema_markup, true)) {
            return null;
        }

        $base = rtrim(config('app.url'), '/');
        $url = $base . route($routeName, [], false);
        $orgId = $base . '/#organization';

        // ── Organization (from $general settings) ──
        $sameAs = collect(['facebook', 'instagram', 'linkedin', 'twitter', 'youtube', 'pinterest'])
            ->map(fn($k) => data_get($general, $k))
            ->filter()
            ->values()
            ->all();

        $address = data_get($general, 'business_address');

        $organization = array_filter([
            '@type' => 'Organization',
            '@id' => $orgId,
            'name' => data_get($general, 'site_name') ?: config('app.name'),
            'url' => $base . '/',
            'logo' => data_get($general, 'header_logo_url'),
            'telephone' => data_get($general, 'phone'),
            'email' => data_get($general, 'contact_email'),
            'address' => $address ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $address,
                'addressCountry' => 'IN',
            ] : null,
            'sameAs' => $sameAs ?: null,
        ]);

        // ── Service ──
        $description = ($seo && filled($seo->meta_description))
            ? $seo->meta_description
            : $page['description'];

        $service = array_filter([
            '@type' => 'Service',
            '@id' => $url . '#service',
            'name' => $page['name'],
            'serviceType' => $page['service_type'] ?? $page['name'],
            'description' => $description,
            'url' => $url,
            'provider' => ['@id' => $orgId],
            'areaServed' => 'IN',
            'audience' => isset($page['audience'])
                ? ['@type' => 'Audience', 'audienceType' => $page['audience']]
                : null,
        ]);

        // ── Breadcrumb ──
        $crumbs = [['Home', $base . '/']];
        if (!empty($page['parent'])) {
            $parent = config("schema_pages.pages.{$page['parent']}");
            $crumbs[] = [$parent['name'], $base . route($page['parent'], [], false)];
        }
        $crumbs[] = [$page['name'], $url];

        $breadcrumb = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($crumbs)->values()->map(fn($c, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $c[0],
                'item' => $c[1],
            ])->all(),
        ];

        $graph = [$organization, $service, $breadcrumb];

        // ── FAQPage (page ke $faqs se) ──
        if ($faqs && count($faqs)) {
            $graph[] = [
                '@type' => 'FAQPage',
                'mainEntity' => collect($faqs)->map(fn($f) => [
                    '@type' => 'Question',
                    'name' => trim(strip_tags($f->question)),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => trim(strip_tags($f->answer)),
                    ],
                ])->values()->all(),
            ];
        }

        return json_encode(
            ['@context' => 'https://schema.org', '@graph' => $graph],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
        );
    }
}