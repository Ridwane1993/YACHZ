# YACHZ

Boutique YACHZ construite avec Laravel 12, Vue 3, Inertia et MySQL. L’interface est en français, mobile d’abord, et reprend l’identité noir et blanc demandée dans le cahier des charges.

## Démarrage local

1. Installer PHP 8.2+, Composer, Node.js et MySQL.
2. Créer une base MySQL nommée `yachz`.
3. Copier `.env.example` vers `.env`, puis renseigner les identifiants MySQL locaux.
4. Installer les dépendances : `composer install` et `npm install`.
5. Générer la clé, créer les tables et charger le catalogue : `php artisan key:generate`, `php artisan migrate`, puis `php artisan db:seed`.
6. Dans deux terminaux, lancer `php artisan serve` et `npm run dev`.
7. Pour créer l’accès admin, renseigner `YACHZ_ADMIN_EMAIL` et `YACHZ_ADMIN_PASSWORD` dans `.env`, relancer `php artisan db:seed`, puis ouvrir `/admin/login`. Exécuter également `php artisan storage:link` pour afficher les photos ajoutées depuis l’admin.

La page d’accueil et le catalogue visuel utilisent les photos livrées dans `public/images/products/`. Leurs originaux sont conservés dans `img/`. Pour régénérer les versions WebP, exécuter `node scripts/optimize-images.mjs`. L’inventaire éditorial et l’affectation des images se trouvent dans [`docs/image-inventory.md`](docs/image-inventory.md).

Le catalogue propose les filtres par catégorie, usage, prix, couleur, taille et disponibilité, avec suggestions de recherche. Les fiches produit peuvent présenter les caractéristiques et l’option de montage. Les setups et leurs remises sont gérés depuis `/admin/setups` et présentés sur `/setups`. L’administration comprend également les commandes détaillées, le suivi de l’encaissement à la livraison et un répertoire clients construit à partir des commandes. Le paiement à la livraison est disponible ; le paiement en ligne, l’OTP par SMS et les envois automatiques WhatsApp nécessitent l’intégration de leurs prestataires officiels.

Les garanties, quartiers exacts, délais et numéro WhatsApp officiel restent à renseigner avant l’ouverture.

## Préparation du lancement

- Le checkout recueille l’e-mail du client et génère un message de prise en compte avec un lien de suivi. Pour l’envoi SMTP, renseigner `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_SCHEME`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` et `MAIL_FROM_NAME` dans `.env`. Ne pas publier ce fichier ni partager ses secrets. `APP_URL` doit contenir le domaine HTTPS public pour que les liens des messages soient corrects.
- L’administration permet d’affecter un livreur et de copier un lien de course à lui transmettre. Le livreur voit l’adresse et les coordonnées utiles, puis confirme la livraison en déposant une photo. La preuve est conservée sur le disque privé et consultable par l’administration.
- `/avis-support` permet de demander le service après-vente pour une commande vérifiée. Un avis produit nécessite une commande livrée et reste invisible jusqu’à sa validation dans `/admin/avis-support`. Le formulaire accepte jusqu’à trois images (JPG, PNG, WebP) ou vidéos (MP4, WebM, MOV) de 10 Mo chacune ; les médias sont présentés dans l’administration et sur la fiche produit après approbation.
- `/admin/contenus` permet de modifier les textes des pages publiques (accueil, services, catalogue, fiches produit, setups, panier, commande, suivi, avis et espace livreur), le bandeau et le Club WhatsApp. Les images des sections éditoriales et des diapositives d’accueil peuvent être remplacées par téléversement d’images JPEG, PNG ou WebP de 5 Mo maximum. Les fiches produits et les setups restent gérés dans leurs rubriques d’administration respectives ; l’image de chaque setup peut également y être téléversée.
- Le paiement en ligne n’est pas activé. Le checkout accepte le paiement à la livraison, en espèces ou par Mobile Money.

Avant mise en production, configurer `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://…`, les identifiants MySQL de production, SMTP et HTTPS. Installer les dépendances de production, compiler les ressources avec `npm run build`, appliquer les migrations avec `php artisan migrate --force`, exécuter `php artisan storage:link`, puis activer le cache de configuration et prévoir des sauvegardes régulières de MySQL et des preuves de livraison. Le déploiement doit aussi être adapté aux outils et chemins proposés par l’hébergeur choisi.
