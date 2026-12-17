<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Regression checks for the optimisation phase: image references, cache busting,
 * LCP image priority, title length, social images and contextual links.
 */
class AssetsAndSeoTest extends TestCase
{
    private const PATHS = [
        '/', '/about', '/services', '/contact', '/terms-and-conditions',
        '/services/bunker-surveys', '/services/pi-claims-surveys', '/services/hull-machinery-surveys',
        '/services/vessel-pre-purchase-inspections', '/services/cargo-inspection-port-captaincy',
        '/services/hydrocarbon-liquid-cargo-surveys', '/services/ship-management-tmsa-audits',
        '/services/lashing-dunnage-verification',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['site.canonical_url' => 'https://www.azzuremarine.com']);
    }

    public static function paths(): array
    {
        return array_combine(self::PATHS, array_map(fn ($p) => [$p], self::PATHS));
    }

    /** @dataProvider paths */
    public function test_every_referenced_image_exists_and_is_versioned(string $path): void
    {
        $html = $this->get($path)->assertOk()->getContent();

        // src, srcset entries and icon links that point at /images/.
        preg_match_all('#https?://[^/"\s]+(/images/[^"\s,?]+)(\?v=\d+)?#', $html, $m, PREG_SET_ORDER);
        $this->assertNotEmpty($m, "No images found on {$path}");

        foreach ($m as $match) {
            [$url, $file] = $match;
            $this->assertFileExists(public_path(ltrim($file, '/')), "{$path} references a missing file {$file}");
            // Open Graph and Twitter images use the canonical host and are fetched by crawlers, not browsers.
            if (! str_starts_with($url, 'https://www.azzuremarine.com')) {
                $this->assertNotEmpty($match[2] ?? '', "{$path}: {$file} has no ?v= cache busting version");
            }
        }
    }

    /** @dataProvider paths */
    public function test_titles_fit_search_results_and_social_tags_are_complete(string $path): void
    {
        $html = $this->get($path)->getContent();

        preg_match('#<title>(.*?)</title>#s', $html, $title);
        $this->assertLessThanOrEqual(60, mb_strlen(html_entity_decode($title[1])), "{$path} title is too long");

        $this->assertMatchesRegularExpression('#<meta property="og:image" content="https://www\.azzuremarine\.com/images/og/[a-z0-9-]+\.jpg">#', $html);
        $this->assertStringContainsString('<meta property="og:image:width" content="1200">', $html);
        $this->assertStringContainsString('<meta property="og:image:alt" content="', $html);
        $this->assertStringContainsString('<meta name="twitter:card" content="summary_large_image">', $html);

        preg_match('#images/og/([a-z0-9-]+\.jpg)#', $html, $og);
        $size = getimagesize(public_path('images/og/'.$og[1]));
        $this->assertSame([1200, 630, 'image/jpeg'], [$size[0], $size[1], $size['mime']]);
    }

    public function test_hero_image_is_prioritised_and_never_lazy_loaded(): void
    {
        $html = $this->get('/')->getContent();

        preg_match('#<picture class="hero__media">.*?</picture>#s', $html, $hero);
        $this->assertNotEmpty($hero);
        $this->assertStringContainsString('fetchpriority="high"', $hero[0]);
        $this->assertStringNotContainsString('loading="lazy"', $hero[0]);
        // Phones, portrait tablets and landscape screens each get their own crop.
        foreach (['hero-ship-portrait-\d+', 'hero-ship-tablet-\d+', 'hero-ship-\d+'] as $variant) {
            $this->assertMatchesRegularExpression('#/images/'.$variant.'\.avif\?v=\d+ \d+w#', $hero[0]);
        }
        // The img src fallback and every srcset entry must exist (covered for all pages above).

        // Every other content image on the page is lazy loaded (the header logo is excluded).
        preg_match_all('#<img [^>]*>#', str_replace($hero[0], '', $html), $imgs);
        foreach ($imgs[0] as $img) {
            if (! str_contains($img, 'azzure-marine-mark')) {
                $this->assertStringContainsString('loading="lazy"', $img);
            }
        }
    }

    public function test_services_about_and_contact_have_prioritised_photo_banners(): void
    {
        foreach (['/services' => 'services', '/about' => 'about', '/contact' => 'contact'] as $path => $banner) {
            $html = $this->get($path)->getContent();

            preg_match('#<picture class="page-header__backdrop">.*?</picture>#s', $html, $picture);
            $this->assertNotEmpty($picture, "{$path} has no banner photo");
            $this->assertStringContainsString('fetchpriority="high"', $picture[0]);
            $this->assertStringNotContainsString('loading="lazy"', $picture[0]);
            $this->assertMatchesRegularExpression('#alt="[^"]+"#', $picture[0], "{$path} banner needs alt text");
            // Wide crop for tablets and desktops, portrait crop for phones, in AVIF and WebP.
            foreach (['12x5', '4x5'] as $crop) {
                foreach (['avif', 'webp'] as $format) {
                    $this->assertMatchesRegularExpression("#/images/banners/{$banner}-{$crop}-\\d+\\.{$format}\\?v=\\d+ \\d+w#", $picture[0]);
                }
            }
            $this->assertStringContainsString('page-header--banner', $html);
        }

        // Service detail and Terms keep their existing headers.
        foreach (['/services/bunker-surveys', '/terms-and-conditions'] as $path) {
            $this->assertStringNotContainsString('page-header--banner', $this->get($path)->getContent());
        }
    }

    public function test_service_pages_link_to_related_services(): void
    {
        foreach (config('site.services') as $service) {
            $this->assertNotEmpty($service['related'] ?? [], "{$service['slug']} has no related services");
            $html = $this->get('/services/'.$service['slug'])->getContent();
            $this->assertStringContainsString('<h3>Related services</h3>', $html);
            foreach ($service['related'] as $slug) {
                $this->assertStringContainsString(route('services.show', $slug), $html);
                $this->get('/services/'.$slug)->assertOk();
            }
        }
    }
}
