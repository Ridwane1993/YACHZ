<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteContent extends Model
{
    protected $fillable = ['key', 'value'];

    private static ?array $loaded = null;

    public static function defaults(): array
    {
        return [
            'announcement' => 'Du mobilier pour travailler, créer et jouer au Bénin.',
            'announcement_cta' => 'Projets sur mesure',
            'announcement_url' => '/services',
            'club_eyebrow' => 'RESTONS EN CONTACT',
            'club_title' => 'Le prochain chapitre de ton espace.',
            'club_description' => 'Le Club WhatsApp YACHZ partagera les nouveautés et les offres avec les personnes inscrites, après leur accord.',
            'club_button_label' => 'Découvrir la boutique',
            'club_button_url' => '/boutique',
            'whatsapp_number' => '',
            'slides' => [
                ['eyebrow' => 'YACHZ · LE TRAVAIL, AUTREMENT', 'title' => 'Ton setup de rêve commence ici.', 'description' => 'Du mobilier pensé pour travailler, créer et jouer dans un espace qui te ressemble.', 'image' => '/images/products/photo_2026-12-14_19-27-17.webp', 'alt' => 'Setup gaming avec bureau et chaise', 'cta' => 'Explorer les bureaux', 'href' => '/boutique?category=bureaux'],
                ['eyebrow' => 'UN ESPACE À TON IMAGE', 'title' => 'Plus de place pour tes idées.', 'description' => 'Découvre des bureaux et équipements pour la productivité, la création et le quotidien.', 'image' => '/images/products/photo_2026-12-14_19-28-05.webp', 'alt' => 'Espace de travail à domicile avec bureau', 'cta' => 'Voir les bureaux', 'href' => '/boutique?category=bureaux'],
                ['eyebrow' => 'PROJETS SUR MESURE', 'title' => 'Un setup complet. Une vision claire.', 'description' => 'Du setup clé en main à l’aménagement de vos espaces de travail, parlons de votre projet.', 'image' => '/images/products/photo_2026-12-14_19-27-58.webp', 'alt' => 'Bureau aménagé dans un espace de travail', 'cta' => 'Découvrir les services', 'href' => '/services'],
            ],
        ];
    }

    public static function allSettings(): array
    {
        if (self::$loaded !== null) {
            return self::$loaded;
        }

        $settings = self::defaults();
        if (Schema::hasTable('site_contents')) {
            foreach (static::query()->get(['key', 'value']) as $item) {
                $settings[$item->key] = $item->key === 'slides'
                    ? (json_decode($item->value, true) ?: $settings['slides'])
                    : $item->value;
            }
        }

        return self::$loaded = $settings;
    }

    public static function publicSettings(): array
    {
        return collect(self::allSettings())->except('slides')->all();
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return self::allSettings()[$key] ?? $default;
    }

    public static function forgetCache(): void
    {
        self::$loaded = null;
    }
}
