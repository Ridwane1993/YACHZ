<?php

namespace Tests\Feature;

use App\Models\SiteContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SiteContentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_public_copy_and_upload_a_site_image(): void
    {
        Storage::fake('public');
        $admin = User::query()->create([
            'name' => 'Test Admin',
            'email' => 'admin@example.test',
            'password' => 'secret',
            'is_admin' => true,
        ]);
        $defaults = SiteContent::defaults();
        $defaults['copy']['accueil_collection_title'] = 'Un titre modifié';
        $defaults['copy']['services_offer_1_title'] = 'Aménagement personnalisé';
        $defaults['copy']['legal_mentions_title'] = 'Mentions légales actualisées';
        $editableLegalBody = str_repeat('Contenu juridique modifiable. ', 99).'Contenu juridique modifiable.';
        $defaults['copy']['legal_mentions_body'] = $editableLegalBody;
        $defaults['slides'][0]['project_cta'] = 'Parlons de ton setup';
        $defaults['slides'][1]['project_cta'] = 'Présente ton projet';

        $response = $this->actingAs($admin)->post('/admin/contenus', [
            '_method' => 'put',
            'announcement' => $defaults['announcement'],
            'announcement_cta' => $defaults['announcement_cta'],
            'announcement_url' => $defaults['announcement_url'],
            'club_eyebrow' => $defaults['club_eyebrow'],
            'club_title' => $defaults['club_title'],
            'club_description' => $defaults['club_description'],
            'club_button_label' => $defaults['club_button_label'],
            'club_button_url' => $defaults['club_button_url'],
            'whatsapp_number' => $defaults['whatsapp_number'],
            'copy' => $defaults['copy'],
            'slides' => $defaults['slides'],
            'uploads' => [
                'accueil_setup_image' => UploadedFile::fake()->createWithContent(
                    'setup.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC'),
                ),
            ],
        ]);

        $response->assertRedirect()->assertSessionHas('success');

        $copy = json_decode(SiteContent::query()->where('key', 'copy')->value('value'), true);
        $this->assertSame('Un titre modifié', $copy['accueil_collection_title']);
        $this->assertSame('Mentions légales actualisées', $copy['legal_mentions_title']);
        $this->assertSame($editableLegalBody, $copy['legal_mentions_body']);
        $this->assertStringStartsWith('/storage/site-content/', $copy['accueil_setup_image']);
        Storage::disk('public')->assertExists(substr($copy['accueil_setup_image'], strlen('/storage/')));

        SiteContent::forgetCache();
        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('siteSettings.copy.accueil_collection_title', 'Un titre modifié')
            ->where('slides.0.project_cta', 'Parlons de ton setup')
            ->where('slides.1.project_cta', 'Présente ton projet'));
        $this->get('/services')->assertInertia(fn (Assert $page) => $page
            ->component('Services/Index')
            ->where('services.0', 'Aménagement personnalisé')
            ->where('offers.0.title', 'Aménagement personnalisé'));
        $this->get('/mentions-legales')->assertInertia(fn (Assert $page) => $page
            ->component('Site/Information')
            ->where('title', 'Mentions légales actualisées')
            ->where('body', $editableLegalBody));
    }

    public function test_invalid_site_image_is_rejected_without_changing_content(): void
    {
        $admin = User::query()->create([
            'name' => 'Test Admin',
            'email' => 'admin@example.test',
            'password' => 'secret',
            'is_admin' => true,
        ]);
        $defaults = SiteContent::defaults();
        $copy = $defaults['copy'];
        $copy['accueil_collection_title'] = 'Titre envoyé';

        $response = $this->actingAs($admin)->put('/admin/contenus', [
            'announcement' => $defaults['announcement'],
            'announcement_cta' => $defaults['announcement_cta'],
            'announcement_url' => $defaults['announcement_url'],
            'club_eyebrow' => $defaults['club_eyebrow'],
            'club_title' => $defaults['club_title'],
            'club_description' => $defaults['club_description'],
            'club_button_label' => $defaults['club_button_label'],
            'club_button_url' => $defaults['club_button_url'],
            'whatsapp_number' => $defaults['whatsapp_number'],
            'copy' => $copy,
            'slides' => $defaults['slides'],
            'uploads' => [
                'accueil_setup_image' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
            ],
        ]);

        $response->assertSessionHasErrors('uploads.accueil_setup_image');
        $this->assertDatabaseMissing('site_contents', ['key' => 'copy']);
    }

    public function test_legacy_project_button_text_is_used_when_slides_have_no_individual_label(): void
    {
        $defaults = SiteContent::defaults();
        $defaults['copy']['accueil_project_link'] = 'Parlons de ton projet';
        $legacySlides = $defaults['slides'];

        foreach ($legacySlides as &$slide) {
            unset($slide['project_cta']);
        }
        unset($slide);

        SiteContent::query()->create([
            'key' => 'copy',
            'value' => json_encode($defaults['copy'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
        SiteContent::query()->create([
            'key' => 'slides',
            'value' => json_encode($legacySlides, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
        SiteContent::forgetCache();

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->where('slides.0.project_cta', 'Parlons de ton projet')
            ->where('slides.1.project_cta', 'Parlons de ton projet')
            ->where('slides.2.project_cta', 'Parlons de ton projet'));
    }
}
