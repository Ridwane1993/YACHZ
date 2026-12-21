<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import StoreFooter from '../Components/StoreFooter.vue';
import StoreHeader from '../Components/StoreHeader.vue';
import StoreFlash from '../Components/StoreFlash.vue';

const props = defineProps({
    slides: { type: Array, required: true },
    products: { type: Array, required: true },
});

const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
const activeSlide = ref(0);
const active = computed(() => props.slides[activeSlide.value]);
const settings = usePage().props.siteSettings;
const copy = settings.copy;
const services = Array.from({ length: 4 }, (_, index) => ({
    number: String(index + 1).padStart(2, '0'),
    title: copy[`accueil_service_${index + 1}_title`],
    image: copy[`accueil_service_${index + 1}_image`],
}));
const slideLabel = (index) => copy.accueil_slider_show.replace('{number}', String(index + 1));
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
].map((file, index) => {
    const number = String(index + 1).padStart(2, '0');

    return {
        file: `/videos/${file}`,
        poster: `/images/team-videos/${number}.jpg`,
        number,
    };
});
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
            <section id="accueil" class="hero" aria-roledescription="carrousel" :aria-label="copy.accueil_hero_label">
                <div class="hero-image" :key="active.image" :style="{ '--hero-background': `url('${active.image}')` }"><img :src="active.image" :alt="active.alt"></div>
                <div class="hero-shade"></div>
                <div class="hero-content" aria-live="polite" aria-atomic="true">
                    <p class="eyebrow eyebrow-light"><span></span>{{ active.eyebrow }}</p>
                    <h1>{{ active.title }}</h1>
                    <p class="hero-description">{{ active.description }}</p>
                    <div class="hero-actions">
                        <a class="button button-white" :href="active.href">{{ active.cta }} <AppArrowIcon direction="up-right" /></a>
                        <a class="text-link text-link-light" href="#services">{{ active.project_cta }} <AppArrowIcon /></a>
                    </div>
                </div>

                <div class="hero-bottom">
                    <span class="hero-caption">{{ copy.accueil_hero_caption }}</span>
                    <div class="slider-controls" :aria-label="copy.accueil_hero_label">
                        <button class="slider-arrow" type="button" :aria-label="copy.accueil_slider_previous" @click="previousSlide"><AppArrowIcon direction="left" /></button>
                        <button v-for="(slide, index) in slides" :key="slide.title" class="slider-dot" :class="{ 'is-active': activeSlide === index }" type="button" :aria-label="slideLabel(index)" :aria-current="activeSlide === index ? 'true' : undefined" @click="goToSlide(index)"></button>
                        <span class="slider-count">0{{ activeSlide + 1 }} <i>/</i> 0{{ slides.length }}</span>
                        <button class="slider-arrow" type="button" :aria-label="copy.accueil_slider_next" @click="nextSlide"><AppArrowIcon /></button>
                    </div>
                </div>
            </section>

            <section class="service-strip" :aria-label="copy.accueil_information_label">
                <div><span class="strip-icon">01</span><p>{{ copy.accueil_strip_payment_label }}<br><b>{{ copy.accueil_strip_payment_value }}</b></p></div>
                <div><span class="strip-icon">02</span><p>{{ copy.accueil_strip_method_label }}<br><b>{{ copy.accueil_strip_method_value }}</b></p></div>
                <div><span class="strip-icon">03</span><p>{{ copy.accueil_strip_delivery_label }}<br><b>{{ copy.accueil_strip_delivery_value }}</b></p></div>
            </section>

            <section id="bureaux" class="section collection-section">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow"><span></span>{{ copy.accueil_collection_eyebrow }}</p>
                        <h2>{{ copy.accueil_collection_title }}</h2>
                    </div>
                    <p class="section-intro">{{ copy.accueil_collection_description }}</p>
                </div>

                <div class="product-grid">
                    <a v-for="(product, index) in products" :key="product.name" class="product-card" :class="`product-card-${index + 1}`" :href="`/produits/${product.slug}`">
                        <div class="product-image-wrap">
                            <img :src="product.image" :alt="product.alt" loading="lazy">
                            <span class="product-index">0{{ index + 1 }}</span>
                            <span class="product-arrow"><AppArrowIcon direction="up-right" /></span>
                        </div>
                        <div class="product-card-meta">
                            <div><p>{{ product.category }}</p><h3>{{ product.name }}</h3><span class="product-card-price">{{ money(product.price) }} FCFA</span></div>
                            <span class="meta-arrow"><AppArrowIcon /></span>
                        </div>
                    </a>
                </div>
                <a class="button button-dark collection-cta" href="#setups">{{ copy.accueil_collection_button }} <AppArrowIcon /></a>
            </section>

            <section id="setups" class="setup-feature">
                <div class="setup-photo">
                    <img :src="copy.accueil_setup_image" :alt="copy.accueil_setup_image_alt" loading="lazy">
                    <span class="photo-label">{{ copy.accueil_setup_photo_label }}</span>
                </div>
                <div class="setup-copy">
                    <p class="eyebrow eyebrow-light"><span></span>{{ copy.accueil_setup_eyebrow }}</p>
                    <h2>{{ copy.accueil_setup_title }}</h2>
                    <p>{{ copy.accueil_setup_description }}</p>
                    <a class="button button-outline-light" href="#inspiration">{{ copy.accueil_setup_button }} <AppArrowIcon direction="up-right" /></a>
                    <div class="setup-indexes"><span>{{ copy.accueil_setup_profile_1 }}</span><span>{{ copy.accueil_setup_profile_2 }}</span><span>{{ copy.accueil_setup_profile_3 }}</span><span>{{ copy.accueil_setup_profile_4 }}</span></div>
                </div>
            </section>

            <section id="services" class="section services-section">
                <div class="section-heading services-heading">
                    <div>
                        <p class="eyebrow"><span></span>{{ copy.accueil_services_eyebrow }}</p>
                        <h2>{{ copy.accueil_services_title }}</h2>
                    </div>
                    <div class="services-side-copy">
                        <p>{{ copy.accueil_services_description }}</p>
                        <a class="text-link" href="#devis">{{ copy.accueil_services_link }} <AppArrowIcon direction="up-right" /></a>
                    </div>
                </div>

                <div class="services-grid">
                    <a v-for="service in services" :key="service.number" class="service-card" href="/services">
                        <div class="service-image"><img :src="service.image" :alt="service.title" loading="lazy"><span>{{ service.number }}</span><b><AppArrowIcon direction="up-right" /></b></div>
                        <h3>{{ service.title }}</h3>
                    </a>
                </div>

                <div id="devis" class="quote-banner">
                    <div><span class="quote-kicker">{{ copy.accueil_quote_kicker }}</span><h3>{{ copy.accueil_quote_title }}</h3></div>
                    <a class="button button-white" href="/services">{{ copy.accueil_quote_button }} <AppArrowIcon direction="up-right" /></a>
                </div>
            </section>

            <section id="inspiration" class="inspiration-section">
                <div class="inspiration-copy">
                    <p class="eyebrow eyebrow-light"><span></span>{{ copy.accueil_inspiration_eyebrow }}</p>
                    <h2>{{ copy.accueil_inspiration_title }}</h2>
                    <p>{{ copy.accueil_inspiration_description }}</p>
                    <a class="text-link text-link-light" href="#bureaux">{{ copy.accueil_inspiration_button }} <AppArrowIcon /></a>
                </div>
                <div class="inspiration-photos">
                    <figure class="inspiration-photo inspiration-photo-tall"><img :src="copy.accueil_inspiration_image_1" :alt="copy.accueil_inspiration_image_1_alt" loading="lazy"><figcaption>{{ copy.accueil_inspiration_caption_1 }}</figcaption></figure>
                    <figure class="inspiration-photo inspiration-photo-short"><img :src="copy.accueil_inspiration_image_2" :alt="copy.accueil_inspiration_image_2_alt" loading="lazy"><figcaption>{{ copy.accueil_inspiration_caption_2 }}</figcaption></figure>
                </div>
            </section>

            <section id="team-yachz" class="section team-videos-section">
                <div class="team-videos-heading">
                    <div>
                        <p class="eyebrow"><span></span>{{ copy.accueil_community_eyebrow }}</p>
                        <h2>{{ copy.accueil_community_title }}</h2>
                    </div>
                    <p>{{ copy.accueil_community_description }}</p>
                </div>
                <div class="team-videos-grid">
                    <article v-for="video in teamVideos" :key="video.file" class="team-video-card">
                        <button class="team-video-preview" type="button" :aria-label="copy.accueil_video_play.replace('{number}', video.number)" @click="selectedTeamVideo = video">
                            <img :src="video.poster" alt="" loading="lazy" decoding="async">
                            <span class="team-video-play" aria-hidden="true">▶</span>
                        </button>
                        <div class="team-video-caption"><span>{{ copy.accueil_community_eyebrow }}</span><span>{{ copy.accueil_video_count.replace('{number}', video.number) }}</span></div>
                    </article>
                </div>
                <Teleport to="body">
                    <div v-if="selectedTeamVideo" class="team-video-modal" role="presentation" @click.self="closeTeamVideo" @keydown.esc="closeTeamVideo">
                        <div class="team-video-dialog" role="dialog" aria-modal="true" :aria-label="copy.accueil_video_dialog">
                            <button class="team-video-close" type="button" :aria-label="copy.accueil_video_close" @click="closeTeamVideo">×</button>
                            <video :key="selectedTeamVideo.file" controls playsinline webkit-playsinline preload="metadata" :poster="selectedTeamVideo.poster">
                                <source :src="selectedTeamVideo.file" type="video/mp4">
                                Votre navigateur ne peut pas lire cette vidéo.
                            </video>
                        </div>
                    </div>
                </Teleport>
            </section>

            <section id="aide" class="section faq-section">
                <div class="faq-title">
                    <p class="eyebrow"><span></span>{{ copy.accueil_faq_eyebrow }}</p>
                    <h2>{{ copy.accueil_faq_title }}</h2>
                </div>
                <div class="faq-list">
                    <details>
                        <summary>{{ copy.accueil_faq_q1 }} <span aria-hidden="true">+</span></summary>
                        <p>{{ copy.accueil_faq_a1 }}</p>
                    </details>
                    <details>
                        <summary>{{ copy.accueil_faq_q2 }} <span aria-hidden="true">+</span></summary>
                        <p>{{ copy.accueil_faq_a2 }}</p>
                    </details>
                    <details>
                        <summary>{{ copy.accueil_faq_q3 }} <span aria-hidden="true">+</span></summary>
                        <p>{{ copy.accueil_faq_a3 }}</p>
                    </details>
                    <details>
                        <summary>{{ copy.accueil_faq_q4 }} <span aria-hidden="true">+</span></summary>
                        <p>{{ copy.accueil_faq_a4 }}</p>
                        <a class="text-link" :href="whatsappHref" target="_blank" rel="noopener noreferrer">{{ copy.accueil_faq_whatsapp_link }} <AppArrowIcon direction="up-right" /></a>
                    </details>
                </div>
            </section>

            <section id="club" class="club-banner">
                <div>
                    <p class="eyebrow"><span></span>{{ settings.club_eyebrow }}</p>
                    <h2>{{ settings.club_title }}</h2>
                </div>
                <p>{{ settings.club_description }}</p>
                <a class="button button-white" :href="settings.club_button_url">{{ settings.club_button_label }} <AppArrowIcon direction="up-right" /></a>
            </section>
        </main>
        <StoreFooter />
    </div>
</template>

<style scoped>
.product-card-price {
    display: block;
    margin-top: 7px;
    color: #555;
    font-size: 10px;
    font-weight: 600;
}

@media (max-width: 640px) {
    .product-card-price {
        margin-top: 5px;
        font-size: 9px;
    }
}
</style>
