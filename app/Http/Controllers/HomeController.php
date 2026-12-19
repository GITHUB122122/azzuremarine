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
        $contact = config('site.contact');
        $faqs = array_map(fn (array $faq) => [
            'question' => $faq['question'],
            'answer' => strtr($faq['answer'], ['{phone}' => $contact['phone']['display'], '{mobile}' => $contact['mobile']['display']]),
        ], config('site.home.faqs'));

        return view('pages.home', [
            'services' => $services,
            'faqs' => $faqs,
            'structuredData' => $schema->graph($schema->organization($services), $schema->website(), $schema->faqPage($faqs)),
        ]);
    }
}
