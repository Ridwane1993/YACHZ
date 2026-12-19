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
            'copy' => self::defaultCopy(),
            'slides' => [
                ['eyebrow' => 'YACHZ · LE TRAVAIL, AUTREMENT', 'title' => 'Ton setup de rêve commence ici.', 'description' => 'Du mobilier pensé pour travailler, créer et jouer dans un espace qui te ressemble.', 'image' => '/images/products/photo_2026-12-14_19-27-17.webp', 'alt' => 'Setup gaming avec bureau et chaise', 'cta' => 'Explorer les bureaux', 'href' => '/boutique?category=bureaux', 'project_cta' => 'Tu as un projet ? Parlons-en'],
                ['eyebrow' => 'UN ESPACE À TON IMAGE', 'title' => 'Plus de place pour tes idées.', 'description' => 'Découvre des bureaux et équipements pour la productivité, la création et le quotidien.', 'image' => '/images/products/photo_2026-12-14_19-28-05.webp', 'alt' => 'Espace de travail à domicile avec bureau', 'cta' => 'Voir les bureaux', 'href' => '/boutique?category=bureaux', 'project_cta' => 'Tu as un projet ? Parlons-en'],
                ['eyebrow' => 'PROJETS SUR MESURE', 'title' => 'Un setup complet. Une vision claire.', 'description' => 'Du setup clé en main à l’aménagement de vos espaces de travail, parlons de votre projet.', 'image' => '/images/products/photo_2026-12-14_19-27-58.webp', 'alt' => 'Bureau aménagé dans un espace de travail', 'cta' => 'Découvrir les services', 'href' => '/services', 'project_cta' => 'Tu as un projet ? Parlons-en'],
            ],
        ];
    }

    public static function copyGroups(): array
    {
        $titles = [
            'navigation' => 'Navigation et pied de page',
            'legal' => 'Pages légales et informations',
            'accueil' => 'Page d’accueil',
            'services' => 'Services sur mesure',
            'catalogue' => 'Catalogue',
            'produit' => 'Fiche produit',
            'setups' => 'Setups',
            'panier' => 'Panier',
            'commande' => 'Commande et paiement',
            'confirmation' => 'Confirmation de commande',
            'suivi' => 'Suivi de commande',
            'avis' => 'Avis et service après-vente',
            'livreur' => 'Espace livreur',
            'messages' => 'Messages du site',
        ];
        $groups = [];

        foreach (self::defaultCopy() as $key => $value) {
            [$group, $label] = explode('_', $key, 2);
            $groups[$group]['title'] = $titles[$group] ?? ucfirst($group);
            $groups[$group]['fields'][] = [
                'key' => $key,
                'label' => self::copyFieldLabel($label),
                'type' => preg_match('/_image(?:_\d+)?$/', $key) ? 'image' : (mb_strlen($value) > 90 ? 'textarea' : 'text'),
                'maxLength' => str_ends_with($key, '_body') ? 20000 : 2000,
            ];
        }

        return array_values($groups);
    }

    public static function imageCopyKeys(): array
    {
        return array_filter(
            array_keys(self::defaultCopy()),
            fn (string $key) => preg_match('/_image(?:_\d+)?$/', $key) === 1,
        );
    }

    public static function allSettings(): array
    {
        if (self::$loaded !== null) {
            return self::$loaded;
        }

        $settings = self::defaults();
        $storedSlides = [];
        if (Schema::hasTable('site_contents')) {
            foreach (static::query()->get(['key', 'value']) as $item) {
                if ($item->key === 'slides') {
                    $storedSlides = json_decode($item->value, true) ?: [];
                    $settings['slides'] = array_replace($settings['slides'], $storedSlides);
                } elseif ($item->key === 'copy') {
                    $settings['copy'] = array_replace($settings['copy'], json_decode($item->value, true) ?: []);
                } else {
                    $settings[$item->key] = $item->value;
                }
            }
        }

        foreach ($settings['slides'] as $index => $slide) {
            if (! array_key_exists('project_cta', $storedSlides[$index] ?? [])) {
                $settings['slides'][$index]['project_cta'] = $settings['copy']['accueil_project_link'] ?? $slide['project_cta'];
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

    private static function copyFieldLabel(string $label): string
    {
        $translations = [
            'announcement' => 'annonce',
            'admin' => 'administration',
            'all' => 'tous',
            'alt' => 'texte alternatif',
            'availability' => 'disponibilité',
            'available' => 'disponible',
            'back' => 'retour',
            'brand' => 'marque',
            'about' => 'à propos',
            'body' => 'contenu',
            'breadcrumb' => 'fil d’Ariane',
            'button' => 'bouton',
            'caption' => 'légende',
            'cash' => 'espèces',
            'city' => 'ville',
            'cgv' => 'CGV',
            'collection' => 'collection',
            'community' => 'communauté',
            'contact' => 'coordonnées',
            'count' => 'compteur',
            'currency' => 'devise',
            'customer' => 'client',
            'delivery' => 'livraison',
            'description' => 'description',
            'discount' => 'remise',
            'empty' => 'vide',
            'email' => 'e-mail',
            'estimated' => 'estimé',
            'eyebrow' => 'surtitre',
            'faq' => 'FAQ',
            'feedback' => 'avis',
            'footer' => 'pied de page',
            'found' => 'trouvé',
            'free' => 'gratuit',
            'hero' => 'bannière',
            'image' => 'image',
            'in' => 'en',
            'inspiration' => 'inspiration',
            'label' => 'libellé',
            'mentions' => 'mentions légales',
            'landmark' => 'repère',
            'link' => 'lien',
            'main' => 'principale',
            'method' => 'mode',
            'mobile' => 'Mobile',
            'money' => 'Money',
            'name' => 'nom',
            'note' => 'note',
            'not' => 'non',
            'order' => 'commande',
            'option' => 'option',
            'out' => 'hors',
            'payment' => 'paiement',
            'phone' => 'téléphone',
            'privacy' => 'confidentialité',
            'photo' => 'photo',
            'price' => 'prix',
            'privacy' => 'confidentialité',
            'processing' => 'en cours',
            'product' => 'produit',
            'profile' => 'profil',
            'project' => 'projet',
            'quantity' => 'quantité',
            'rating' => 'note',
            'request' => 'demande',
            'result' => 'résultat',
            'search' => 'recherche',
            'selected' => 'sélectionné',
            'service' => 'service',
            'setup' => 'setup',
            'show' => 'afficher',
            'size' => 'taille',
            'singular' => 'singulier',
            'plural' => 'pluriel',
            'sort' => 'tri',
            'status' => 'statut',
            'step' => 'étape',
            'stock' => 'stock',
            'strip' => 'bandeau',
            'subtotal' => 'sous-total',
            'summary' => 'récapitulatif',
            'text' => 'texte',
            'title' => 'titre',
            'to' => 'à',
            'total' => 'total',
            'track' => 'suivi',
            'usage' => 'usage',
            'video' => 'vidéo',
            'view' => 'voir',
            'write' => 'rédiger',
            'warranty' => 'garantie',
            'zone' => 'zone',
            'whatsapp' => 'WhatsApp',
        ];
        $words = explode('_', $label);
        $words = array_map(fn (string $word) => $translations[$word] ?? $word, $words);

        return ucfirst(implode(' ', $words));
    }

    private static function defaultCopy(): array
    {
        return [
            'navigation_bureaux' => 'Bureaux',
            'navigation_chaises' => 'Chaises',
            'navigation_accessoires' => 'Accessoires',
            'navigation_setups' => 'Setups',
            'navigation_services' => 'Services sur mesure',
            'navigation_announcement_brand' => 'YACHZ',
            'navigation_home_aria' => 'YACHZ, accueil',
            'navigation_open_menu' => 'Ouvrir le menu',
            'navigation_close_menu' => 'Fermer le menu',
            'navigation_view_cart' => 'Voir le panier',
            'navigation_home' => 'Accueil',
            'navigation_main_label' => 'Navigation principale',
            'navigation_cart' => 'Panier',
            'navigation_footer_description' => 'Mobilier pour le travail, le gaming et la création.',
            'navigation_back_to_top' => 'Retour en haut',
            'navigation_copyright' => '© YACHZ',
            'navigation_country_currency' => 'Bénin · Franc CFA (XOF)',
            'navigation_track_order' => 'Suivre une commande',
            'navigation_feedback' => 'Avis et service après-vente',
            'navigation_admin' => 'Administration',
            'navigation_footer_mentions' => 'Mentions légales',
            'navigation_footer_terms' => 'Conditions générales de vente',
            'navigation_footer_privacy' => 'Politique de confidentialité',
            'navigation_footer_about' => 'À propos',
            'legal_mentions_title' => 'Mentions légales',
            'legal_mentions_body' => <<<'TEXT'
ÉDITEUR DU SITE
Le présent site est édité par YACHZ.
Raison sociale : [à compléter]
Forme juridique, numéro RCCM et IFU : [à compléter]
Adresse du siège : [à compléter]
Responsable de publication : [à compléter]
Téléphone : [à compléter]
E-mail : infos@yachz.com

HÉBERGEMENT
Nom, adresse postale, téléphone et coordonnées de l’hébergeur : [à compléter].

PROPRIÉTÉ INTELLECTUELLE
Les textes, visuels, logos et autres éléments du site sont protégés par les règles applicables de propriété intellectuelle. Toute reproduction ou utilisation non autorisée est interdite, sauf accord préalable ou exception légale.

CONTACT
Pour toute question concernant le site, contacte YACHZ à infos@yachz.com ou aux coordonnées indiquées ci-dessus.

Modèle à compléter avec les informations officielles de l’entreprise et de l’hébergeur avant publication définitive.
TEXT,
            'legal_cgv_title' => 'Conditions générales de vente',
            'legal_cgv_body' => <<<'TEXT'
1. OBJET
Les présentes conditions encadrent les commandes de produits proposées sur le site YACHZ. La passation d’une commande vaut acceptation des conditions applicables au moment de l’achat.

2. PRODUITS ET PRIX
Les caractéristiques essentielles des produits sont indiquées sur leurs fiches. Les prix sont affichés en francs CFA (XOF). Les frais et possibilités de livraison hors des zones annoncées sont confirmés par YACHZ avant validation de la commande.

3. COMMANDE
Après réception d’une commande, l’équipe YACHZ peut contacter le client afin de vérifier les coordonnées, la disponibilité des articles et les modalités de livraison. La commande est préparée après confirmation par l’équipe.

4. LIVRAISON
La livraison est annoncée comme gratuite à Cotonou, Abomey-Calavi et Porto-Novo. Pour une autre localité, la possibilité de livraison, le délai indicatif et les frais sont communiqués au client avant confirmation. Le client doit fournir une adresse et un numéro de téléphone permettant la livraison.

5. PAIEMENT
Le paiement s’effectue à la livraison, en espèces ou par Mobile Money selon le mode convenu avec l’équipe YACHZ. Le montant final est confirmé avant l’expédition.

6. RÉCEPTION, GARANTIE ET RÉCLAMATIONS
Le client est invité à vérifier le produit à sa réception et à signaler rapidement tout problème à YACHZ. Les garanties applicables sont précisées sur la fiche du produit et demeurent soumises aux dispositions légales applicables. Pour une réclamation, contacte infos@yachz.com ou le service client YACHZ.

7. ANNULATION ET DROITS LÉGAUX
Pour demander une modification ou une annulation, contacte YACHZ dès que possible en indiquant la référence de commande. Les droits impératifs du consommateur prévus par la législation applicable restent réservés.

Ces conditions constituent un modèle à faire vérifier et compléter, notamment pour l’identité juridique du vendeur et les règles locales applicables.
TEXT,
            'legal_privacy_title' => 'Politique de confidentialité',
            'legal_privacy_body' => <<<'TEXT'
DONNÉES COLLECTÉES
Lors d’une commande ou d’une demande, YACHZ peut recueillir le nom, le numéro de téléphone, l’adresse e-mail, l’adresse de livraison, les informations sur les articles commandés et les échanges avec le service client.

UTILISATION
Ces informations servent à traiter et confirmer les commandes, organiser la livraison, répondre aux demandes et assurer le suivi après-vente. Elles ne sont pas vendues. Elles peuvent être communiquées aux personnes chargées du traitement ou de la livraison, dans la mesure nécessaire à leur mission.

CONSERVATION ET SÉCURITÉ
Les données sont conservées pendant la durée nécessaire à ces finalités et aux obligations légales applicables. YACHZ met en œuvre des mesures raisonnables pour en limiter l’accès et protéger leur confidentialité.

COOKIES
Le site peut utiliser les cookies nécessaires à son fonctionnement, notamment pour la session et le panier. Si des outils de mesure d’audience ou de publicité sont ajoutés, leurs usages et les choix de consentement correspondants devront être précisés ici.

VOS DEMANDES
Pour toute demande d’accès, de rectification ou concernant l’utilisation de tes données, écris à infos@yachz.com. Les demandes sont traitées conformément aux règles applicables en matière de protection des données.

Cette politique est un modèle à vérifier et compléter selon les traitements réellement effectués par YACHZ et la législation applicable.
TEXT,
            'legal_about_title' => 'À propos de YACHZ',
            'legal_about_body' => <<<'TEXT'
YACHZ accompagne celles et ceux qui souhaitent créer un espace de travail, de jeu ou de création qui leur ressemble.

La boutique propose du mobilier et des équipements sélectionnés pour différents usages : télétravail, études, création, trading ou gaming. L’équipe propose également des conseils et des projets d’aménagement sur mesure, pour les particuliers comme pour les espaces professionnels.

Notre démarche est simple : comprendre ton besoin, t’aider à choisir une solution adaptée et t’accompagner jusqu’à la livraison. Pour toute question ou pour parler d’un projet, contacte l’équipe YACHZ depuis la page Services ou à infos@yachz.com.

YACHZ est basée au Bénin et présente ses prix en francs CFA (XOF).
TEXT,
            'accueil_hero_label' => 'Découvrir YACHZ',
            'accueil_hero_caption' => 'MOBILIER · CRÉATION · PRODUCTIVITÉ',
            'accueil_slider_previous' => 'Diapositive précédente',
            'accueil_slider_next' => 'Diapositive suivante',
            'accueil_slider_show' => 'Afficher la diapositive {number}',
            'accueil_information_label' => 'Informations pratiques',
            'accueil_video_play' => 'Lire la vidéo {number} de la Team YACHZ',
            'accueil_video_dialog' => 'Vidéo de la Team YACHZ',
            'accueil_video_close' => 'Fermer la vidéo',
            'accueil_video_count' => '{number} / 06',
            'accueil_project_link' => 'Tu as un projet ? Parlons-en',
            'accueil_strip_payment_label' => 'Paiement',
            'accueil_strip_payment_value' => 'À la livraison',
            'accueil_strip_method_label' => 'Au choix',
            'accueil_strip_method_value' => 'Espèces ou Mobile Money',
            'accueil_strip_delivery_label' => 'Livraison gratuite',
            'accueil_strip_delivery_value' => 'Cotonou · Abomey-Calavi · Porto-Novo',
            'accueil_collection_eyebrow' => 'LA COLLECTION',
            'accueil_collection_title' => 'La base de ton espace idéal.',
            'accueil_collection_description' => 'Des bureaux et des équipements à choisir selon ton espace, ton usage et ta façon de travailler.',
            'accueil_collection_button' => 'Découvrir les setups',
            'accueil_setup_image' => '/images/products/photo_2026-12-14_19-28-20.webp',
            'accueil_setup_image_alt' => 'Setup de bureau YACHZ avec écran et chaise',
            'accueil_setup_photo_label' => 'INSPIRATION · YACHZ',
            'accueil_setup_eyebrow' => 'UN SETUP QUI TE RESSEMBLE',
            'accueil_setup_title' => 'Tout commence par ton usage.',
            'accueil_setup_description' => 'Gaming, trading, création, études ou télétravail : YACHZ imagine des ensembles adaptés à différents profils et accompagne chacun dans le choix de son espace.',
            'accueil_setup_button' => 'Trouver l’inspiration',
            'accueil_setup_profile_1' => 'GAMER',
            'accueil_setup_profile_2' => 'TRADER',
            'accueil_setup_profile_3' => 'CRÉATEUR',
            'accueil_setup_profile_4' => 'TÉLÉTRAVAIL',
            'accueil_services_eyebrow' => 'AU-DELÀ DU MOBILIER',
            'accueil_services_title' => 'Un projet ? On le construit.',
            'accueil_services_description' => 'Des solutions sur mesure pour les particuliers, les entreprises et les espaces de travail.',
            'accueil_services_link' => 'Parler de ton projet',
            'accueil_service_1_title' => 'Setup clé en main',
            'accueil_service_1_image' => '/images/products/photo_2026-12-14_19-27-17.webp',
            'accueil_service_2_title' => 'Aménagement de bureau',
            'accueil_service_2_image' => '/images/products/photo_2026-12-14_19-28-09.webp',
            'accueil_service_3_title' => 'Coworking et salles de travail',
            'accueil_service_3_image' => '/images/products/photo_2026-12-14_19-28-05.webp',
            'accueil_service_4_title' => 'Fabrication sur mesure',
            'accueil_service_4_image' => '/images/products/photo_2026-12-14_19-28-41.webp',
            'accueil_quote_kicker' => 'YACHZ · SERVICES',
            'accueil_quote_title' => 'Parle-nous de ton espace.',
            'accueil_quote_button' => 'Demander un devis',
            'accueil_inspiration_eyebrow' => 'INSPIRATION',
            'accueil_inspiration_title' => 'Le setup est personnel.',
            'accueil_inspiration_description' => 'Un bureau pensé pour les longues sessions. Un coin de travail à la maison. Un espace qui donne envie de créer.',
            'accueil_inspiration_button' => 'Découvrir les bureaux',
            'accueil_inspiration_image_1' => '/images/products/photo_2026-12-14_19-27-25.webp',
            'accueil_inspiration_image_1_alt' => 'Setup gaming avec bureau et éclairage d’ambiance',
            'accueil_inspiration_caption_1' => '01 / GAMING',
            'accueil_inspiration_image_2' => '/images/products/photo_2026-12-14_19-28-11.webp',
            'accueil_inspiration_image_2_alt' => 'Espace de travail aménagé à domicile',
            'accueil_inspiration_caption_2' => '02 / TRAVAIL',
            'accueil_community_eyebrow' => 'LA COMMUNAUTÉ YACHZ',
            'accueil_community_title' => 'Rejoins la Team YACHZ.',
            'accueil_community_description' => 'Ils ont commencé leur setup. À ton tour. Vidéos de nos clients, publiées avec leur accord.',
            'accueil_faq_eyebrow' => 'INFORMATIONS PRATIQUES',
            'accueil_faq_title' => 'Des questions ? On t’explique.',
            'accueil_faq_q1' => 'Comment régler ma commande ?',
            'accueil_faq_a1' => 'Le paiement se fait à la livraison. Tu peux régler le montant de ta commande en espèces ou par Mobile Money directement au livreur.',
            'accueil_faq_q2' => 'Comment fonctionne la livraison ?',
            'accueil_faq_a2' => 'La livraison est gratuite à Cotonou, Abomey-Calavi et Porto-Novo. Pour une autre ville, l’équipe YACHZ confirmera la possibilité de livraison et les frais avant de valider la commande.',
            'accueil_faq_q3' => 'Peux-tu aménager un espace sur mesure ?',
            'accueil_faq_a3' => 'Oui. YACHZ propose des setups clé en main, l’aménagement de bureaux et d’espaces de coworking, ainsi que la fabrication sur mesure.',
            'accueil_faq_q4' => 'Comment poser une question avant de commander ?',
            'accueil_faq_a4' => 'Écris-nous sur WhatsApp : l’équipe YACHZ pourra répondre à tes questions avant ta commande.',
            'accueil_faq_whatsapp_link' => 'Écrire à YACHZ sur WhatsApp',
            'services_breadcrumb' => 'Services sur mesure',
            'services_eyebrow' => 'YACHZ · PROJETS SUR MESURE',
            'services_title' => 'On imagine ton espace.',
            'services_description' => 'Du setup clé en main à l’aménagement d’espaces professionnels, les services YACHZ accompagnent les projets de différentes tailles.',
            'services_hero_image' => '/images/products/photo_2026-12-14_19-28-05.webp',
            'services_hero_image_alt' => 'Espace de travail aménagé à domicile',
            'services_offer_1_title' => 'Setup clé en main',
            'services_offer_1_description' => 'Décris ton besoin et l’équipe pourra étudier une proposition adaptée au projet.',
            'services_offer_2_title' => 'Aménagement de bureau',
            'services_offer_2_description' => 'Décris ton besoin et l’équipe pourra étudier une proposition adaptée au projet.',
            'services_offer_3_title' => 'Coworking et salles de travail',
            'services_offer_3_description' => 'Décris ton besoin et l’équipe pourra étudier une proposition adaptée au projet.',
            'services_offer_4_title' => 'Fabrication sur mesure',
            'services_offer_4_description' => 'Décris ton besoin et l’équipe pourra étudier une proposition adaptée au projet.',
            'services_process_eyebrow' => 'COMMENT ÇA SE PASSE',
            'services_process_title' => 'De l’idée au projet.',
            'services_process_step_1' => 'Tu nous présentes ton besoin.',
            'services_process_step_2' => 'Tu partages les détails de ton espace.',
            'services_process_step_3' => 'L’équipe étudie ta demande.',
            'services_process_step_4' => 'YACHZ revient vers toi pour la suite.',
            'services_request_eyebrow' => 'DEMANDE DE DEVIS',
            'services_request_title' => 'Parle-nous de ton projet.',
            'services_request_description' => 'Décris ton espace et le service souhaité. Ta demande sera transmise à l’équipe YACHZ.',
            'services_name_label' => 'Nom complet',
            'services_phone_label' => 'Téléphone',
            'services_city_label' => 'Ville',
            'services_city_placeholder' => 'Choisir une ville',
            'services_service_label' => 'Service',
            'services_service_placeholder' => 'Choisir un service',
            'services_project_label' => 'Décris ton projet',
            'services_submit' => 'Envoyer ma demande',
            'catalogue_breadcrumb' => 'Boutique',
            'catalogue_eyebrow' => 'LE CATALOGUE YACHZ',
            'catalogue_title' => 'Un espace à ton image.',
            'catalogue_description' => 'Parcours les bureaux, chaises et accessoires. Filtre les produits selon tes envies.',
            'catalogue_search_label' => 'Rechercher un produit',
            'catalogue_category_label' => 'Catégorie',
            'catalogue_all_categories' => 'Toutes les catégories',
            'catalogue_usage_label' => 'Usage',
            'catalogue_all_usages' => 'Tous les usages',
            'catalogue_color_label' => 'Couleur',
            'catalogue_all_colors' => 'Toutes les couleurs',
            'catalogue_size_label' => 'Taille',
            'catalogue_all_sizes' => 'Toutes les tailles',
            'catalogue_availability_label' => 'Disponibilité',
            'catalogue_all_availability' => 'Toutes les disponibilités',
            'catalogue_in_stock' => 'En stock',
            'catalogue_out_of_stock' => 'Épuisés',
            'catalogue_min_price' => 'Prix min.',
            'catalogue_max_price' => 'Prix max.',
            'catalogue_sort_label' => 'Trier les produits',
            'catalogue_sort_recommended' => 'Recommandés',
            'catalogue_sort_price_asc' => 'Prix croissant',
            'catalogue_sort_price_desc' => 'Prix décroissant',
            'catalogue_sort_name' => 'Nom',
            'catalogue_apply_filters' => 'Appliquer les filtres',
            'catalogue_price_currency' => 'Prix affichés en XOF',
            'catalogue_result_singular' => 'article',
            'catalogue_result_plural' => 'articles',
            'catalogue_empty_eyebrow' => 'RIEN À AFFICHER',
            'catalogue_empty_title' => 'Aucun résultat pour le moment.',
            'catalogue_empty_description' => 'Essaie une autre recherche ou affiche toutes les catégories.',
            'catalogue_show_all' => 'Voir tout le catalogue',
            'produit_breadcrumb' => 'Boutique',
            'produit_in_stock' => 'En stock',
            'produit_unavailable' => 'Indisponible',
            'produit_color_label' => 'Couleur',
            'produit_size_label' => 'Taille',
            'produit_assembly_label' => 'Montage à domicile',
            'produit_assembly_price' => 'Ajout de {price} FCFA par produit.',
            'produit_quantity_label' => 'Quantité',
            'produit_add_to_cart' => 'Ajouter au panier',
            'produit_dimensions_label' => 'Dimensions',
            'produit_box_contents_label' => 'Contenu du carton',
            'produit_description_label' => 'Description',
            'produit_delivery_label' => 'Livraison et paiement',
            'produit_delivery_description' => 'La livraison est gratuite à Cotonou, Abomey-Calavi et Porto-Novo. Pour une autre ville, YACHZ confirmera la possibilité de livraison et les frais avant de valider la commande. Le paiement se fait à la livraison : le livreur encaisse le montant convenu en espèces ou par Mobile Money.',
            'produit_warranty_label' => 'Garantie et retours',
            'produit_warranty_paragraph_1' => 'Chaque produit est vérifié par l’équipe YACHZ avant de quitter notre stock.',
            'produit_warranty_paragraph_2' => 'Livraison avec installation : dans la plupart des cas, on livre et on installe nous-mêmes chez toi. On vérifie ensemble que tout est en ordre avant de partir.',
            'produit_warranty_paragraph_3' => 'Livraison sans installation : ouvre et vérifie ton colis devant le livreur, avant qu’il reparte. Si quelque chose ne va pas, on le règle sur place.',
            'produit_warranty_paragraph_4' => 'Garantie 3 mois : si un défaut de fabrication apparaît après la livraison, écris-nous sur WhatsApp. On répare ou on remplace la pièce.',
            'produit_warranty_paragraph_5' => 'La garantie ne couvre pas les dégâts causés par une mauvaise utilisation, un choc ou une modification du produit.',
            'produit_assembly_video' => 'Voir la vidéo de montage',
            'produit_thumbnail_label' => 'Voir une autre photo de',
            'produit_reviews_eyebrow' => 'AVIS CLIENTS',
            'produit_reviews_title' => 'Leur expérience.',
            'produit_write_review' => 'Donner mon avis',
            'produit_no_reviews' => 'Aucun avis publié pour le moment.',
            'produit_related_eyebrow' => 'À DÉCOUVRIR',
            'produit_related_title' => 'Dans la même collection.',
            'setups_breadcrumb' => 'Setups',
            'setups_eyebrow' => 'CHOISIS TON UNIVERS',
            'setups_title' => 'Des setups par profil.',
            'setups_description' => 'Des compositions proposées par l’équipe YACHZ. Choisis un profil pour découvrir les produits du pack et sa remise.',
            'setups_empty_eyebrow' => 'BIENTÔT DISPONIBLE',
            'setups_empty_title' => 'Les premiers setups se préparent.',
            'setups_empty_description' => 'L’équipe YACHZ ajoutera les compositions et les produits conseillés ici.',
            'setups_shop_button' => 'Voir la boutique',
            'setups_detail_breadcrumb' => 'Setups',
            'setups_products_title' => 'Dans ce setup',
            'setups_products_description' => 'Les stocks et les prix sont revérifiés côté serveur lors de l’ajout au panier.',
            'setups_quantity_label' => 'Quantité :',
            'setups_subtotal' => 'Sous-total des produits',
            'setups_discount' => 'Remise du pack ({percent} %)',
            'setups_estimated_total' => 'Total estimé',
            'setups_delivery_note' => 'Livraison gratuite à Cotonou, Abomey-Calavi et Porto-Novo. Pour une autre ville, disponibilité et frais à confirmer.',
            'setups_add_to_cart' => 'Ajouter le setup au panier',
            'setups_processing' => 'Ajout…',
            'panier_breadcrumb' => 'Panier',
            'panier_eyebrow' => 'TA SÉLECTION',
            'panier_title' => 'Ton panier.',
            'panier_description' => 'Les montants sont recalculés côté serveur avant l’enregistrement de la commande.',
            'panier_unit' => 'FCFA / unité',
            'panier_assembly' => 'Montage à domicile',
            'panier_quantity' => 'Quantité',
            'panier_remove' => 'Retirer',
            'panier_summary' => 'RÉCAPITULATIF',
            'panier_subtotal' => 'Sous-total',
            'panier_delivery' => 'Livraison',
            'panier_free_delivery' => 'Gratuite dans les villes couvertes',
            'panier_provisional_total' => 'Total provisoire',
            'panier_continue' => 'Continuer la commande',
            'panier_delivery_note' => 'Livraison gratuite à Cotonou, Abomey-Calavi et Porto-Novo. Pour une autre ville, disponibilité et frais seront confirmés par YACHZ avant validation.',
            'panier_empty_eyebrow' => 'RIEN POUR L’INSTANT',
            'panier_empty_title' => 'Ton panier est vide.',
            'panier_shop_button' => 'Découvrir la boutique',
            'commande_breadcrumb' => 'Livraison et paiement',
            'commande_eyebrow' => 'DERNIÈRE ÉTAPE',
            'commande_title' => 'Où te livrer ?',
            'commande_description' => 'Renseigne tes coordonnées et ton quartier. L’équipe confirmera la commande avant sa préparation.',
            'commande_contact_title' => 'Coordonnées',
            'commande_contact_description' => 'Le téléphone sert à te joindre pour confirmer la livraison.',
            'commande_name_label' => 'Nom complet',
            'commande_email_label' => 'Adresse e-mail',
            'commande_phone_label' => 'Numéro de téléphone',
            'commande_phone_hint' => 'Utilisé par l’équipe et le livreur pour te joindre au sujet de la commande.',
            'commande_phone_placeholder' => 'Ex. +229 01 23 45 67 89',
            'commande_address_title' => 'Adresse de livraison',
            'commande_address_description' => 'La livraison est gratuite à Cotonou, Abomey-Calavi et Porto-Novo.',
            'commande_city_label' => 'Ville',
            'commande_city_placeholder' => 'Choisir une ville',
            'commande_other_city' => 'Autre ville / commune',
            'commande_other_city_label' => 'Précise ta ville ou commune',
            'commande_district_label' => 'Quartier',
            'commande_landmark_label' => 'Repère pour le livreur',
            'commande_landmark_placeholder' => 'Ex. près d’un lieu connu dans le quartier',
            'commande_outside_zone' => 'Hors de ces trois villes, YACHZ confirmera la possibilité de livraison et ses frais avant de valider la commande. Le total final sera communiqué avant confirmation.',
            'commande_free_delivery_city' => 'La livraison est gratuite dans cette ville.',
            'commande_payment_title' => 'Paiement à la livraison',
            'commande_payment_description' => 'Tu règleras le montant total de ta commande directement au livreur, au moment de la remise.',
            'commande_cash' => 'Espèces',
            'commande_cash_description' => 'Montant à remettre au livreur à la réception.',
            'commande_mobile_money' => 'Mobile Money',
            'commande_mobile_description' => 'Tu paieras le livreur au moment de la livraison.',
            'commande_summary' => 'TA COMMANDE',
            'commande_assembly' => 'Montage à domicile',
            'commande_subtotal' => 'Sous-total',
            'commande_discount_label' => 'Remise',
            'commande_delivery' => 'Livraison',
            'commande_delivery_to_define' => 'À préciser',
            'commande_delivery_to_confirm' => 'À confirmer',
            'commande_free' => 'Gratuite',
            'commande_total' => 'Total',
            'commande_provisional_total' => 'Total provisoire',
            'commande_terms' => 'Je confirme que mes coordonnées et mon adresse sont correctes.',
            'commande_save' => 'Enregistrer la commande',
            'commande_processing' => 'Enregistrement…',
            'commande_disclaimer' => 'L’équipe YACHZ te contactera pour confirmer ta commande avant sa préparation.',
            'confirmation_eyebrow' => 'COMMANDE ENREGISTRÉE',
            'confirmation_thank_you' => 'Merci, {customer}.',
            'confirmation_copy_1' => 'Ta commande {number} a été enregistrée sur le site. L’équipe YACHZ doit la confirmer avant sa préparation.',
            'confirmation_copy_2' => 'Adresse e-mail enregistrée pour la confirmation : {email}. Garde le lien de suivi : les coordonnées du livreur y apparaîtront après son affectation.',
            'confirmation_summary' => 'RÉCAPITULATIF',
            'confirmation_discount_label' => 'Remise pack',
            'confirmation_delivery_to_confirm' => 'À confirmer',
            'confirmation_free_delivery' => 'Gratuite',
            'confirmation_provisional_total' => 'Total provisoire · hors livraison',
            'confirmation_total_due' => 'Total à la livraison',
            'confirmation_outside_note' => 'YACHZ te contactera pour confirmer la possibilité de livraison dans ta ville et ses frais. Le montant affiché est provisoire et n’inclut pas ces frais.',
            'confirmation_delivery_confirmed' => 'Les frais de livraison ont été confirmés. Le montant total de {amount} FCFA est à régler au livreur en {method}.',
            'confirmation_free_delivery_note' => 'Le montant de {amount} FCFA est à régler au livreur en {method}. La livraison est gratuite à Cotonou, Abomey-Calavi et Porto-Novo.',
            'confirmation_whatsapp' => 'Confirmer aussi sur WhatsApp',
            'confirmation_whatsapp_unavailable' => 'Le numéro WhatsApp officiel n’est pas encore configuré. La commande reste enregistrée dans la base et pourra être traitée depuis l’administration.',
            'confirmation_track' => 'Suivre ma commande',
            'confirmation_back_to_shop' => 'Retour à la boutique',
            'suivi_breadcrumb' => 'Suivi de commande',
            'suivi_eyebrow' => 'TON SUIVI',
            'suivi_title' => 'Où en est ta commande ?',
            'suivi_description' => 'Utilise le lien sécurisé reçu par e-mail ou saisis le jeton de suivi de ta commande.',
            'suivi_token_label' => 'Jeton de suivi',
            'suivi_search' => 'Rechercher',
            'suivi_not_found' => 'Aucune commande trouvée avec ce jeton. Vérifie le lien reçu par e-mail puis réessaie.',
            'suivi_delivery' => 'Livraison',
            'suivi_free_delivery' => 'Livraison gratuite',
            'suivi_fee_to_confirm' => 'Frais à confirmer',
            'suivi_provisional_total' => 'Total provisoire · hors livraison',
            'suivi_total_due' => 'Total à régler à la livraison',
            'suivi_outside_note' => 'YACHZ te contactera pour confirmer la possibilité de livraison et ses frais. Le montant affiché n’inclut pas encore ces frais.',
            'suivi_payment_note' => 'Le montant est à régler au livreur en {method}.',
            'suivi_courier' => 'Livreur affecté',
            'suivi_delivered_on' => 'Commande livrée le {date}',
            'suivi_status_awaiting_payment' => 'En attente de paiement',
            'suivi_status_awaiting_confirmation' => 'À confirmer par l’équipe',
            'suivi_status_paid' => 'Payée',
            'suivi_status_preparing' => 'En préparation',
            'suivi_status_out_for_delivery' => 'En livraison',
            'suivi_status_delivered' => 'Livrée',
            'suivi_status_cancelled' => 'Annulée',
            'avis_breadcrumb' => 'Avis et service après-vente',
            'avis_eyebrow' => 'À TON ÉCOUTE',
            'avis_title' => 'Ton retour compte.',
            'avis_description' => 'Vérifie ta commande avec sa référence et le téléphone utilisé, puis laisse un avis ou écris à l’équipe YACHZ.',
            'avis_reason_label' => 'Motif',
            'avis_support_option' => 'Demande au service après-vente',
            'avis_review_option' => 'Avis sur un produit livré',
            'avis_order_label' => 'Numéro de commande',
            'avis_order_placeholder' => 'YZ-…',
            'avis_phone_label' => 'Téléphone de la commande',
            'avis_product_label' => 'Produit acheté',
            'avis_product_placeholder' => 'Choisir le produit',
            'avis_rating_label' => 'Ta note',
            'avis_message_review' => 'Ton avis',
            'avis_message_support' => 'Décris ta demande',
            'avis_submit' => 'Envoyer',
            'avis_processing' => 'Envoi…',
            'avis_privacy' => 'Les avis ne seront publiés qu’après modération. Les avis ne peuvent être déposés que pour une commande livrée et un article acheté.',
            'livreur_breadcrumb' => 'Espace livreur',
            'livreur_eyebrow' => 'ESPACE LIVREUR',
            'livreur_title' => 'Course',
            'livreur_description' => 'Consulte les informations utiles à cette livraison.',
            'livreur_status_label' => 'STATUT',
            'livreur_status_delivered' => 'Livrée',
            'livreur_status_out_for_delivery' => 'En cours de livraison',
            'livreur_status_preparing' => 'En préparation',
            'livreur_customer' => 'Client',
            'livreur_phone' => 'Téléphone',
            'livreur_whatsapp' => 'Contacter sur WhatsApp',
            'livreur_address' => 'Adresse',
            'livreur_landmark' => 'Repère',
            'livreur_items' => 'Articles',
            'livreur_to_collect' => 'À encaisser',
            'livreur_payment_method' => 'Mode choisi',
            'livreur_cash' => 'Espèces',
            'livreur_delivered_note' => 'Livraison confirmée le {date}. Paiement enregistré comme encaissé. Merci.',
            'livreur_confirm_delivery' => 'Confirmer la livraison',
            'livreur_payment_received' => 'J’ai encaissé {amount} XOF selon le mode indiqué.',
            'livreur_proof_label' => 'Photo de preuve (JPEG, PNG ou WebP, 5 Mo maximum)',
            'livreur_confirmation' => 'Je confirme avoir remis la commande au client.',
            'livreur_submit' => 'Confirmer comme livrée',
            'livreur_processing' => 'Enregistrement…',
            'livreur_not_active' => 'La course sera disponible ici dès qu’elle passera au statut « En livraison ».',
            'messages_cart_quantity_stock' => 'La quantité choisie dépasse le stock disponible.',
            'messages_cart_assembly_unavailable' => 'Le montage à domicile n’est pas proposé pour ce produit.',
            'messages_cart_option_unavailable' => 'Cette option n’est pas disponible pour ce produit.',
            'messages_cart_add_success' => 'Article ajouté au panier.',
            'messages_checkout_empty_start' => 'Ajoute un article au panier pour continuer.',
            'messages_checkout_empty_submit' => 'Ton panier est vide.',
            'messages_feedback_order_not_found' => 'Commande introuvable avec ce numéro et ce téléphone.',
            'messages_feedback_review_after_delivery' => 'Un avis peut être publié après la livraison de la commande.',
            'messages_feedback_duplicate_review' => 'Un avis a déjà été envoyé pour ce produit et cette commande.',
            'messages_feedback_review_success' => 'Merci pour ton avis. Il sera publié après validation.',
            'messages_feedback_support_success' => 'Ta demande SAV a été transmise à l’équipe YACHZ.',
            'messages_setup_stock_unavailable' => 'Le stock disponible ne permet pas d’ajouter le setup « {name} » au panier.',
            'messages_setup_add_success' => 'Setup ajouté au panier. La remise sera recalculée lors de la commande.',
            'messages_service_request_success' => 'Ta demande a bien été enregistrée. Les coordonnées de contact de l’équipe YACHZ restent à configurer.',
            'messages_courier_delivery_success' => 'Livraison confirmée. Merci.',
        ];
    }
}
