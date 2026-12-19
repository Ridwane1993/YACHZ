<?php

namespace Tests\Feature;

use App\Models\SiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SiteInformationPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_information_pages_are_public_and_render_their_editable_content(): void
    {
        SiteContent::forgetCache();

        $pages = [
            '/mentions-legales' => ['legal_mentions_title', 'legal_mentions_body', 'navigation_footer_mentions', 'Mentions légales'],
            '/conditions-generales-de-vente' => ['legal_cgv_title', 'legal_cgv_body', 'navigation_footer_terms', 'Conditions générales de vente'],
            '/politique-de-confidentialite' => ['legal_privacy_title', 'legal_privacy_body', 'navigation_footer_privacy', 'Politique de confidentialité'],
            '/a-propos' => ['legal_about_title', 'legal_about_body', 'navigation_footer_about', 'À propos'],
        ];
        $copy = SiteContent::defaults()['copy'];

        foreach ($pages as $uri => [$titleKey, $bodyKey, $footerKey, $footerLabel]) {
            $this->get($uri)->assertInertia(fn (Assert $page) => $page
                ->component('Site/Information')
                ->where('title', $copy[$titleKey])
                ->where('body', $copy[$bodyKey])
                ->where("siteSettings.copy.{$footerKey}", $footerLabel));
        }
    }
}
