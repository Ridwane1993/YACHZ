<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import StoreFooter from '../Components/StoreFooter.vue';
import StoreHeader from '../Components/StoreHeader.vue';
import StoreFlash from '../Components/StoreFlash.vue';

const props = defineProps({
    slides: { type: Array, required: true },
    products: { type: Array, required: true },
    services: { type: Array, required: true },
});

const activeSlide = ref(0);
const active = computed(() => props.slides[activeSlide.value]);
const settings = usePage().props.siteSettings;
const whatsappDigits = computed(() => {
    let digits = String(settings.whatsapp_number || '0142089386').replace(/\D/g, '');
    if (digits.startsWith('00')) digits = digits.slice(2);
    return digits.startsWith('229') ? digits : `229${digits}`;
});
const whatsappHref = computed(() => `https://wa.me/${whatsappDigits.value}?text=${encodeURIComponent('Bonjour YACHZ, j’ai une question avant de passer commande.')}`);
const selectedTeamVideo = ref(null);
const teamVideos = [
    'video_2026-12-14_16-20-31.mp4',
    'video_2026-12-14_16-20-43.mp4',
    'video_2026-12-14_16-20-47.mp4',
    'video_2026-12-14_16-20-51.mp4',
    'video_2026-12-14_16-21-02.mp4',
    'video_2026-12-14_16-21-12.mp4',
].map((file, index) => ({ file: `/videos/${file}`, number: String(index + 1).padStart(2, '0') }));
let timer;

function goToSlide(index) {
    activeSlide.value = (index + props.slides.length) % props.slides.length;
}

function nextSlide() {
    goToSlide(activeSlide.value + 1);
}

function previousSlide() {
    goToSlide(activeSlide.value - 1);
}

onMounted(() => {
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        timer = window.setInterval(nextSlide, 6500);
    }
});

onBeforeUnmount(() => window.clearInterval(timer));

function closeTeamVideo() {
    selectedTeamVideo.value = null;
}
</script>

<template>
    <div id="top" class="site-shell">
        <StoreHeader />
        <StoreFlash />
        <main>
            <section id="accueil" class="hero" aria-roledescription="carrousel" aria-label="Découvrir YACHZ">
                <div class="hero-image" :key="active.image" :style="{ '--hero-background': `url('${active.image}')` }"><img :src="active.image" :alt="active.alt"></div>
                <div class="hero-shade"></div>
                <div class="hero-content" aria-live="polite" aria-atomic="true">
                    <p class="eyebrow eyebrow-light"><span></span>{{ active.eyebrow }}</p>
                    <h1>{{ active.title }}</h1>
                    <p class="hero-description">{{ active.description }}</p>
                    <div class="hero-actions">
                        <a class="button button-white" :href="active.href">{{ active.cta }} <span aria-hidden="true">↗</span></a>
                        <a class="text-link text-link-light" href="#services">Tu as un projet ? Parlons-en <span aria-hidden="true">→</span></a>
                    </div>
                </div>

                <div class="hero-bottom">
                    <span class="hero-caption">MOBILIER · CRÉATION · PRODUCTIVITÉ</span>
                    <div class="slider-controls" aria-label="Commandes du carrousel">
                        <button class="slider-arrow" type="button" aria-label="Diapositive précédente" @click="previousSlide">←</button>
                        <button v-for="(slide, index) in slides" :key="slide.title" class="slider-dot" :class="{ 'is-active': activeSlide === index }" type="button" :aria-label="`Afficher la diapositive ${index + 1}`" :aria-current="activeSlide === index ? 'true' : undefined" @click="goToSlide(index)"></button>
                        <span class="slider-count">0{{ activeSlide + 1 }} <i>/</i> 0{{ slides.length }}</span>
                        <button class="slider-arrow" type="button" aria-label="Diapositive suivante" @click="nextSlide">→</button>
                    </div>
                </div>
            </section>

            <section class="service-strip" aria-label="Informations pratiques">
                <div><span class="strip-icon">01</span><p>Paiement<br><b>À la livraison</b></p></div>
                <div><span class="strip-icon">02</span><p>Au choix<br><b>Espèces ou Mobile Money</b></p></div>
                <div><span class="strip-icon">03</span><p>Livraison gratuite<br><b>Cotonou · Abomey-Calavi · Porto-Novo</b></p></div>
            </section>

            <section id="bureaux" class="section collection-section">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow"><span></span>LA COLLECTION</p>
                        <h2>La base de ton<br><em>espace idéal.</em></h2>
                    </div>
                    <p class="section-intro">Des bureaux et des équipements à choisir selon ton espace, ton usage et ta façon de travailler.</p>
                </div>

                <div class="product-grid">
                    <a v-for="(product, index) in products" :key="product.name" class="product-card" :class="`product-card-${index + 1}`" :href="`/produits/${product.slug}`">
                        <div class="product-image-wrap">
                            <img :src="product.image" :alt="product.alt" loading="lazy">
                            <span class="product-index">0{{ index + 1 }}</span>
                            <span class="product-arrow" aria-hidden="true">↗</span>
                        </div>
                        <div class="product-card-meta">
                    <div><p>{{ product.category }}</p><h3>{{ product.name }}</h3></div>
                            <span class="meta-arrow" aria-hidden="true">→</span>
                        </div>
                    </a>
                </div>
                <a class="button button-dark collection-cta" href="#setups">Découvrir les setups <span aria-hidden="true">→</span></a>
            </section>

            <section id="setups" class="setup-feature">
                <div class="setup-photo">
                    <img :src="'/images/products/photo_2026-12-14_19-28-20.webp'" alt="Setup de bureau YACHZ avec écran et chaise" loading="lazy">
                    <span class="photo-label">INSPIRATION · YACHZ</span>
                </div>
                <div class="setup-copy">
                    <p class="eyebrow eyebrow-light"><span></span>UN SETUP QUI TE RESSEMBLE</p>
                    <h2>Tout commence<br>par <em>ton usage.</em></h2>
                    <p>Gaming, trading, création, études ou télétravail : YACHZ imagine des ensembles adaptés à différents profils et accompagne chacun dans le choix de son espace.</p>
                    <a class="button button-outline-light" href="#inspiration">Trouver l’inspiration <span aria-hidden="true">↗</span></a>
                    <div class="setup-indexes"><span>GAMER</span><span>TRADER</span><span>CRÉATEUR</span><span>TÉLÉTRAVAIL</span></div>
                </div>
            </section>

            <section id="services" class="section services-section">
                <div class="section-heading services-heading">
                    <div>
                        <p class="eyebrow"><span></span>AU-DELÀ DU MOBILIER</p>
                        <h2>Un projet ?<br><em>On le construit.</em></h2>
                    </div>
                    <div class="services-side-copy">
                        <p>Des solutions sur mesure pour les particuliers, les entreprises et les espaces de travail.</p>
                        <a class="text-link" href="#devis">Parler de ton projet <span aria-hidden="true">↗</span></a>
                    </div>
                </div>

                <div class="services-grid">
                    <a v-for="service in services" :key="service.number" class="service-card" href="/services">
                        <div class="service-image"><img :src="service.image" :alt="service.title" loading="lazy"><span>{{ service.number }}</span><b aria-hidden="true">↗</b></div>
                        <h3>{{ service.title }}</h3>
                    </a>
                </div>

                <div id="devis" class="quote-banner">
                    <div><span class="quote-kicker">YACHZ · SERVICES</span><h3>Parle-nous de ton espace.</h3></div>
                    <a class="button button-white" href="/services">Demander un devis <span aria-hidden="true">↗</span></a>
                </div>
            </section>

            <section id="inspiration" class="inspiration-section">
                <div class="inspiration-copy">
                    <p class="eyebrow eyebrow-light"><span></span>INSPIRATION</p>
                    <h2>Le setup est<br><em>personnel.</em></h2>
                    <p>Un bureau pensé pour les longues sessions. Un coin de travail à la maison. Un espace qui donne envie de créer.</p>
                    <a class="text-link text-link-light" href="#bureaux">Découvrir les bureaux <span aria-hidden="true">→</span></a>
                </div>
                <div class="inspiration-photos">
                    <figure class="inspiration-photo inspiration-photo-tall"><img :src="'/images/products/photo_2026-12-14_19-27-25.webp'" alt="Setup gaming avec bureau et éclairage d’ambiance" loading="lazy"><figcaption>01 / GAMING</figcaption></figure>
                    <figure class="inspiration-photo inspiration-photo-short"><img :src="'/images/products/photo_2026-12-14_19-28-11.webp'" alt="Espace de travail aménagé à domicile" loading="lazy"><figcaption>02 / TRAVAIL</figcaption></figure>
                </div>
            </section>

            <section id="team-yachz" class="section team-videos-section">
                <div class="team-videos-heading">
                    <div>
                        <p class="eyebrow"><span></span>LA COMMUNAUTÉ YACHZ</p>
                        <h2>Rejoins la<br><em>Team YACHZ.</em></h2>
                    </div>
                    <p>Ils ont commencé leur setup. À ton tour. Vidéos de nos clients, publiées avec leur accord.</p>
                </div>
                <div class="team-videos-grid">
                    <article v-for="video in teamVideos" :key="video.file" class="team-video-card">
                        <button class="team-video-preview" type="button" :aria-label="`Lire la vidéo ${video.number} de la Team YACHZ`" @click="selectedTeamVideo = video">
                            <video muted playsinline preload="metadata" tabindex="-1" aria-hidden="true">
                                <source :src="video.file" type="video/mp4">
                            </video>
                            <span class="team-video-play" aria-hidden="true">▶</span>
                        </button>
                        <div class="team-video-caption"><span>TEAM YACHZ</span><span>{{ video.number }} / 06</span></div>
                    </article>
                </div>
                <Teleport to="body">
                    <div v-if="selectedTeamVideo" class="team-video-modal" role="presentation" @click.self="closeTeamVideo" @keydown.esc="closeTeamVideo">
                        <div class="team-video-dialog" role="dialog" aria-modal="true" aria-label="Vidéo de la Team YACHZ">
                            <button class="team-video-close" type="button" aria-label="Fermer la vidéo" @click="closeTeamVideo">×</button>
                            <video :key="selectedTeamVideo.file" controls autoplay playsinline>
                                <source :src="selectedTeamVideo.file" type="video/mp4">
                                Votre navigateur ne peut pas lire cette vidéo.
                            </video>
                        </div>
                    </div>
                </Teleport>
            </section>

            <section id="aide" class="section faq-section">
                <div class="faq-title">
                    <p class="eyebrow"><span></span>INFORMATIONS PRATIQUES</p>
                    <h2>Des questions ?<br><em>On t’explique.</em></h2>
                </div>
                <div class="faq-list">
                    <details>
                        <summary>Comment régler ma commande ? <span aria-hidden="true">+</span></summary>
                        <p>Le paiement se fait à la livraison. Tu peux régler le montant de ta commande en espèces ou par Mobile Money directement au livreur.</p>
                    </details>
                    <details>
                        <summary>Comment fonctionne la livraison ? <span aria-hidden="true">+</span></summary>
                        <p>La livraison est gratuite à Cotonou, Abomey-Calavi et Porto-Novo. Pour une autre ville, l’équipe YACHZ confirmera la possibilité de livraison et les frais avant de valider la commande.</p>
                    </details>
                    <details>
                        <summary>Peux-tu aménager un espace sur mesure ? <span aria-hidden="true">+</span></summary>
                        <p>Oui. YACHZ propose des setups clé en main, l’aménagement de bureaux et d’espaces de coworking, ainsi que la fabrication sur mesure.</p>
                    </details>
                    <details>
                        <summary>Comment poser une question avant de commander ? <span aria-hidden="true">+</span></summary>
                        <p>Écris-nous sur WhatsApp : l’équipe YACHZ pourra répondre à tes questions avant ta commande.</p>
                        <a class="text-link" :href="whatsappHref" target="_blank" rel="noopener noreferrer">Écrire à YACHZ sur WhatsApp <span aria-hidden="true">↗</span></a>
                    </details>
                </div>
            </section>

            <section id="club" class="club-banner">
                <div>
                    <p class="eyebrow eyebrow-light"><span></span>{{ settings.club_eyebrow }}</p>
                    <h2>{{ settings.club_title }}</h2>
                </div>
                <p>{{ settings.club_description }}</p>
                <a class="button button-white" :href="settings.club_button_url">{{ settings.club_button_label }} <span aria-hidden="true">↗</span></a>
            </section>
        </main>
        <StoreFooter />
    </div>
</template>
