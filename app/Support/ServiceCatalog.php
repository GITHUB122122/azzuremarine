<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;

/**
 * Single read point for the eight official services.
 *
 * BACKEND INTEGRATION POINT: replace config('site.services') with a Service
 * model query (e.g. Service::orderBy('sort')->get()->toArray()) returning the
 * same keys. Controllers and views only rely on the array shape.
 */
class ServiceCatalog
{
    public function all(): Collection
    {
        return collect(config('site.services'))->map(fn (array $service) => $this->hydrate($service));
    }

    public function find(string $slug): ?array
    {
        return $this->all()->firstWhere('slug', $slug);
    }

    private function hydrate(array $service): array
    {
        return $service + [
            'image' => 'images/services/'.$service['slug'],
            'url' => Route::has('services.show') ? route('services.show', $service['slug']) : null,
            'body' => [],
            'points' => [],
            'points_title' => 'Scope of service',
            'closing' => [],
            'related' => [],
        ];
    }
}
