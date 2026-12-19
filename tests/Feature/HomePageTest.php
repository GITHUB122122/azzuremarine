<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_homepage_renders_all_eight_official_services(): void
    {
        $response = $this->get('/')->assertOk();

        foreach ([
            'Bunker Surveys', 'P&amp;I Claims Surveys', 'Hull &amp; Machinery Surveys',
            'Vessel Pre Purchase Inspections', 'Cargo Inspection &amp; Port Captaincy',
            'Hydrocarbon &amp; Liquid Cargo Surveys', 'Ship Management &amp; TMSA Audits',
            'Lashing &amp; Dunnage Verification',
        ] as $title) {
            $response->assertSee($title, false);
        }

        $this->assertSame(8, substr_count($response->getContent(), 'class="service-card '));
        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
    }

    public function test_staging_is_kept_out_of_search_indexes(): void
    {
        config(['site.indexable' => false]);

        $this->get('/')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
    }

    public function test_production_mode_is_indexable_with_sitemap(): void
    {
        config(['site.indexable' => true, 'site.canonical_url' => 'https://www.azzuremarine.com']);

        $this->get('/')
            ->assertHeaderMissing('X-Robots-Tag')
            ->assertSee('<link rel="canonical" href="https://www.azzuremarine.com/">', false)
            ->assertSee('application/ld+json', false);

        $this->get('/robots.txt')->assertSee('Sitemap: https://www.azzuremarine.com/sitemap.xml');
        $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>https://www.azzuremarine.com/</loc>', false);
    }

    public function test_structured_data_is_valid_json_with_verified_contact(): void
    {
        $html = $this->get('/')->getContent();
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $data = json_decode($m[1] ?? '', true);

        $this->assertIsArray($data);
        $org = $data['@graph'][0];
        $this->assertSame('Azzure Marine Associates FZE', $org['legalName']);
        $this->assertSame('+97192282978', $org['telephone']);
        $this->assertSame('Fujairah', $org['address']['addressLocality']);
        $this->assertCount(8, $org['hasOfferCatalog']['itemListElement']);
    }

    public function test_homepage_sections_render_verified_content(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        foreach (['mission', 'values', 'who-we-serve', 'coverage', 'faq'] as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html, "Missing #{$id} section");
        }
        $this->assertStringContainsString(e(config('site.policies')[1]['text']), $html);
        $this->assertStringContainsString('Ethics Policy', $html);
        $this->assertSame(6, substr_count($html, 'class="audiences__item'));
        $this->assertSame(8, substr_count($html, '<details class="faq__item"'));
        $this->assertStringNotContainsString('{phone}', $html);

        // Every Who We Serve link points at an official service page.
        preg_match('#<ul class="audiences__grid">.*?</section>#s', $html, $audiences);
        preg_match_all('#href="[^"]*/services/([a-z-]+)"#', $audiences[0], $links);
        $this->assertNotEmpty($links[1]);
        $slugs = array_column(config('site.services'), 'slug');
        foreach ($links[1] as $slug) {
            $this->assertContains($slug, $slugs);
        }

        // FAQ structured data mirrors the visible questions.
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $faq = collect(json_decode($m[1], true)['@graph'])->firstWhere('@type', 'FAQPage');
        $this->assertCount(8, $faq['mainEntity']);
        foreach ($faq['mainEntity'] as $question) {
            $this->assertStringContainsString(e($question['name']), $html);
        }
    }
}
