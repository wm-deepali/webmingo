<?php

namespace App\Http\Controllers;

use App\Models\SeoPage;
use Illuminate\Support\Facades\Route;

class SitemapController extends Controller
{
    public function index()
    {
        $base = rtrim(config('app.url'), '/');
        $baseHost = parse_url($base, PHP_URL_HOST);

        $urls = SeoPage::active()
            ->where('in_sitemap', true)
            ->where(function ($q) {
                // NULL robots ko bhi include karo (NOT LIKE NULL pe fail hota hai)
                $q->whereNull('robots')->orWhere('robots', 'not like', 'noindex%');
            })
            ->orderByDesc('sitemap_priority')
            ->get()
            ->map(fn(SeoPage $page) => [
                'loc' => $this->resolveLoc($page, $base, $baseHost),
                'lastmod' => optional($page->updated_at)->toAtomString(),
                'changefreq' => $page->sitemap_changefreq ?: 'monthly',
                'priority' => number_format((float) ($page->sitemap_priority ?: 0.5), 1),
            ])
            ->unique('loc')
            ->values();

        return response()
            ->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $base = rtrim(config('app.url'), '/');

        $body = "User-agent: *\n"
            . "Disallow: /admin\n"
            . "Disallow: /login\n"
            . "Disallow: /otp/\n\n"
            . "Sitemap: {$base}/sitemap.xml\n";

        return response($body, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    private function resolveLoc(SeoPage $page, string $base, ?string $baseHost): string
    {
        // 1. Canonical, sirf agar main domain ka ho (subdomain wala ignore)
        $canonical = $page->canonical_url;
        if ($canonical && parse_url($canonical, PHP_URL_HOST) === $baseHost) {
            return $canonical;
        }

        // 2. page_key = route name -> main domain + route path
        if ($page->page_key && Route::has($page->page_key)) {
            try {
                return $base . route($page->page_key, [], false);
            } catch (\Throwable $e) {
                // route ko parameter chahiye (e.g. blog-detail) -> slug fallback
            }
        }

        // 3. Slug fallback
        $slug = trim((string) $page->slug, '/');

        return $slug === '' ? $base . '/' : $base . '/' . $slug;
    }
}