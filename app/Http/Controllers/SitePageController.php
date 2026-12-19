<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Inertia\Inertia;
use Inertia\Response;

class SitePageController extends Controller
{
    private const PAGES = [
        'mentions-legales' => [
            'title' => 'legal_mentions_title',
            'body' => 'legal_mentions_body',
            'eyebrow' => 'INFORMATIONS LÉGALES',
        ],
        'conditions-generales-de-vente' => [
            'title' => 'legal_cgv_title',
            'body' => 'legal_cgv_body',
            'eyebrow' => 'INFORMATIONS CLIENTS',
        ],
        'politique-de-confidentialite' => [
            'title' => 'legal_privacy_title',
            'body' => 'legal_privacy_body',
            'eyebrow' => 'DONNÉES PERSONNELLES',
        ],
        'a-propos' => [
            'title' => 'legal_about_title',
            'body' => 'legal_about_body',
            'eyebrow' => 'LA MARQUE',
        ],
    ];

    public function __invoke(string $slug): Response
    {
        $page = self::PAGES[$slug] ?? abort(404);
        $copy = SiteContent::get('copy', SiteContent::defaults()['copy']);

        return Inertia::render('Site/Information', [
            'title' => $copy[$page['title']],
            'body' => $copy[$page['body']],
            'eyebrow' => $page['eyebrow'],
        ]);
    }
}
