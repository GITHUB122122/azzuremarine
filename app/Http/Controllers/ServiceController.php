<?php

namespace App\Http\Controllers;

use App\Support\ServiceCatalog;
use App\Support\StructuredData;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(private ServiceCatalog $catalog, private StructuredData $schema) {}

    public function index(): View
    {
        $services = $this->catalog->all();
        $breadcrumbs = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Services', 'url' => route('services.index')],
        ];

        return view('pages.services.index', [
            'services' => $services,
            'breadcrumbs' => $breadcrumbs,
            'structuredData' => $this->schema->graph(
                $this->schema->organization($services),
                $this->schema->webPage('CollectionPage', route('services.index'), 'Marine Surveying & Inspection Services'),
                $this->schema->breadcrumbs($breadcrumbs),
            ),
        ]);
    }

    public function show(string $slug): View
    {
        $service = $this->catalog->find($slug);
        abort_unless($service, 404);

        $breadcrumbs = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Services', 'url' => route('services.index')],
            ['label' => $service['title'], 'url' => $service['url']],
        ];

        return view('pages.services.show', [
            'service' => $service,
            'services' => $this->catalog->all(),
            'others' => $this->catalog->all()->reject(fn ($s) => $s['slug'] === $slug)->values(),
            'breadcrumbs' => $breadcrumbs,
            'structuredData' => $this->schema->graph(
                $this->schema->organization(),
                $this->schema->service($service),
                $this->schema->breadcrumbs($breadcrumbs),
            ),
        ]);
    }
}
