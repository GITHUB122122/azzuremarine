<?php

namespace App\Http\Controllers;

use App\Support\ServiceCatalog;
use App\Support\StructuredData;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(ServiceCatalog $catalog, StructuredData $schema): View
    {
        $services = $catalog->all();

        return view('pages.home', [
            'services' => $services,
            'structuredData' => $schema->graph($schema->organization($services), $schema->website()),
        ]);
    }
}
