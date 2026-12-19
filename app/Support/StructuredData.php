<?php

namespace App\Support;

use Illuminate\Support\Collection;

/** Builds schema.org JSON-LD nodes using the canonical site origin. */
class StructuredData
{
    public function absolute(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH) ?: '/';
        $fragment = parse_url($url, PHP_URL_FRAGMENT);

        return config('site.canonical_url').$path.($fragment ? '#'.$fragment : '');
    }

    public function organizationId(): string
    {
        return config('site.canonical_url').'/#organization';
    }

    public function organization(?Collection $services = null): array
    {
        $site = config('site');
        $base = $site['canonical_url'];
        $contact = $site['contact'];

        return array_filter([
            '@type' => 'ProfessionalService',
            '@id' => $this->organizationId(),
            'name' => $site['company']['name'],
            'legalName' => $site['company']['legal_name'],
            'description' => $site['company']['summary'],
            'url' => $base.'/',
            'logo' => $base.'/'.$site['company']['logo'],
            'image' => $base.'/images/og/home.jpg',
            'telephone' => $contact['phone']['e164'],
            'email' => $contact['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'postOfficeBoxNumber' => '51072',
                'addressLocality' => $contact['address']['locality'],
                'addressCountry' => $contact['address']['country_code'],
            ],
            'areaServed' => ['@type' => 'Country', 'name' => 'United Arab Emirates'],
            'hasOfferCatalog' => $services ? [
                '@type' => 'OfferCatalog',
                'name' => 'Marine surveying and inspection services',
                'itemListElement' => $services->values()->map(fn ($s) => [
                    '@type' => 'Offer',
                    'itemOffered' => array_filter([
                        '@type' => 'Service',
                        'name' => $s['title'],
                        'description' => $s['description'],
                        'url' => $s['url'] ? $this->absolute($s['url']) : null,
                    ]),
                ])->all(),
            ] : null,
        ]);
    }

    public function website(): array
    {
        $base = config('site.canonical_url');

        return [
            '@type' => 'WebSite',
            '@id' => $base.'/#website',
            'url' => $base.'/',
            'name' => config('site.company.name'),
            'publisher' => ['@id' => $this->organizationId()],
        ];
    }

    /** @param array<array{label: string, url: string}> $items */
    public function breadcrumbs(array $items): array
    {
        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($item, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['label'],
                'item' => $this->absolute($item['url']),
            ])->all(),
        ];
    }

    public function webPage(string $type, string $url, string $name): array
    {
        return [
            '@type' => $type,
            '@id' => $this->absolute($url).'#webpage',
            'url' => $this->absolute($url),
            'name' => $name,
            'isPartOf' => ['@id' => config('site.canonical_url').'/#website'],
            'about' => ['@id' => $this->organizationId()],
        ];
    }

    public function service(array $service): array
    {
        return [
            '@type' => 'Service',
            '@id' => $this->absolute($service['url']).'#service',
            'name' => $service['title'],
            'serviceType' => $service['heading'] ?? $service['title'],
            'description' => $service['description'],
            'url' => $this->absolute($service['url']),
            'image' => config('site.canonical_url').'/'.$service['image'].'-3x2-1200.webp',
            'provider' => ['@id' => $this->organizationId()],
            'areaServed' => ['@type' => 'Country', 'name' => 'United Arab Emirates'],
        ];
    }

    /** @param  array<array{question: string, answer: string}>  $faqs  Plain text, as shown on the page. */
    public function faqPage(array $faqs): array
    {
        return [
            '@type' => 'FAQPage',
            '@id' => $this->absolute(route('home')).'#faq',
            'mainEntity' => array_map(fn (array $faq) => [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['answer']],
            ], $faqs),
        ];
    }

    public function graph(array ...$nodes): array
    {
        return ['@context' => 'https://schema.org', '@graph' => array_values($nodes)];
    }
}
