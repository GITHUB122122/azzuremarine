<?php

namespace App\Http\Controllers;

use App\Support\ServiceCatalog;
use App\Support\StructuredData;
use Illuminate\View\View;

/** Static content pages. Content comes from config/site.php or the page view. */
class PageController extends Controller
{
    public function __construct(private ServiceCatalog $catalog, private StructuredData $schema) {}

    public function about(): View
    {
        return $this->page('pages.about', 'about', 'About Us', 'AboutPage');
    }

    public function contact(): View
    {
        return $this->page('pages.contact', 'contact', 'Contact Us', 'ContactPage', [
            'services' => $this->catalog->all(),
        ]);
    }

    public function terms(): View
    {
        return $this->page('pages.terms', 'terms', 'Terms and Conditions', 'WebPage');
    }

    private function page(string $view, string $route, string $label, string $type, array $data = []): View
    {
        $breadcrumbs = [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => $label, 'url' => route($route)],
        ];

        return view($view, $data + [
            'breadcrumbs' => $breadcrumbs,
            'structuredData' => $this->schema->graph(
                $this->schema->organization(),
                $this->schema->webPage($type, route($route), $label),
                $this->schema->breadcrumbs($breadcrumbs),
            ),
        ]);
    }
}
