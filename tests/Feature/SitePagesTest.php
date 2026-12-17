<?php

namespace Tests\Feature;

use Tests\TestCase;

class SitePagesTest extends TestCase
{
    private const SLUGS = [
        'bunker-surveys', 'pi-claims-surveys', 'hull-machinery-surveys', 'vessel-pre-purchase-inspections',
        'cargo-inspection-port-captaincy', 'hydrocarbon-liquid-cargo-surveys', 'ship-management-tmsa-audits',
        'lashing-dunnage-verification',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['site.canonical_url' => 'https://www.azzuremarine.com']);
    }

    public static function pages(): array
    {
        $pages = [
            'about' => ['/about', 'About Azzure Marine Associates'],
            'services' => ['/services', 'Marine Surveying &amp; Inspection Services'],
            'contact' => ['/contact', 'Contact Azzure Marine Associates'],
            'terms' => ['/terms-and-conditions', 'Terms and Conditions'],
        ];
        foreach (self::SLUGS as $slug) {
            $pages[$slug] = ['/services/'.$slug, null];
        }

        return $pages;
    }

    /** @dataProvider pages */
    public function test_page_renders_with_seo_basics(string $path, ?string $h1): void
    {
        $response = $this->get($path)->assertOk();
        $html = $response->getContent();

        $this->assertSame(1, substr_count($html, '<h1'), 'exactly one h1');
        if ($h1) {
            $this->assertMatchesRegularExpression('#<h1[^>]*>'.preg_quote($h1, '#').'</h1>#', $html);
        }
        $response->assertSee('<link rel="canonical" href="https://www.azzuremarine.com'.$path.'">', false);
        $this->assertMatchesRegularExpression('#<meta name="description" content="[^"]{50,160}">#', $html);
        $this->assertMatchesRegularExpression('#<nav class="breadcrumbs"#', $html);

        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $this->assertIsArray(json_decode($m[1] ?? '', true), 'valid JSON-LD');

        // Staging protection is preserved on every page
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_titles_are_unique(): void
    {
        $titles = collect(self::pages())->map(function ($page) {
            preg_match('#<title>(.*?)</title>#', $this->get($page[0])->getContent(), $m);

            return $m[1];
        });

        $this->assertCount($titles->count(), $titles->unique());
    }

    public function test_service_detail_shows_official_content_and_preselects_service(): void
    {
        $this->get('/services/ship-management-tmsa-audits')
            ->assertSee('Ship Management or TMSA Audits')
            ->assertSee('TMSA navigational audits')
            ->assertSee('<option value="ship-management-tmsa-audits" selected', false);
    }

    public function test_unknown_service_returns_404(): void
    {
        $this->get('/services/not-a-service')->assertNotFound();
    }

    public function test_legacy_urls_redirect_permanently(): void
    {
        $this->get('/index.html')->assertStatus(301)->assertRedirect('/');
        $this->get('/about.html')->assertStatus(301)->assertRedirect('/about');
        $this->get('/services.html')->assertStatus(301)->assertRedirect('/services');
        $this->get('/contact.html')->assertStatus(301)->assertRedirect('/contact');
        $this->get('/termsandconditions.html')->assertStatus(301)->assertRedirect('/terms-and-conditions');
        $this->get('/partnerships.html')->assertStatus(301)->assertRedirect('/about#partnerships');
    }

    public function test_sitemap_lists_every_page(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();

        foreach (self::pages() as [$path]) {
            $this->assertStringContainsString('<loc>https://www.azzuremarine.com'.$path.'</loc>', $xml);
        }
        $this->assertStringContainsString('<loc>https://www.azzuremarine.com/</loc>', $xml);
    }

    public function test_enquiry_forms_never_post_before_backend_integration(): void
    {
        foreach (['/', '/services', '/services/bunker-surveys', '/contact'] as $path) {
            preg_match_all('#<form class="enquiry-form[^>]*>#', $this->get($path)->getContent(), $m);
            $this->assertNotEmpty($m[0], "form present on {$path}");
            foreach ($m[0] as $tag) {
                $this->assertStringContainsString('data-backend-pending', $tag);
                $this->assertStringNotContainsString('action=', $tag);
            }
        }
    }

    public function test_homepage_cards_link_to_service_pages(): void
    {
        $html = $this->get('/')->getContent();

        foreach (self::SLUGS as $slug) {
            $this->assertStringContainsString('href="'.url('/services/'.$slug).'"', $html);
        }
    }
}
