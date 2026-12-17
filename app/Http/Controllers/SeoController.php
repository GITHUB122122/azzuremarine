<?php

namespace App\Http\Controllers;

use App\Support\ServiceCatalog;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $lines = config('site.indexable')
            ? ['User-agent: *', 'Allow: /', '', 'Sitemap: '.config('site.canonical_url').'/sitemap.xml']
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /** Lists every public page. Add new routes here as they are built. */
    public function sitemap(ServiceCatalog $catalog): Response
    {
        $base = config('site.canonical_url');
        $urls = collect([route('home'), route('about'), route('services.index')])
            ->merge($catalog->all()->pluck('url'))
            ->merge([route('contact'), route('terms')])
            ->map(fn ($url) => '  <url><loc>'.e($base.(parse_url($url, PHP_URL_PATH) ?: '/')).'</loc></url>')
            ->implode("\n");

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n".$urls."\n".'</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
