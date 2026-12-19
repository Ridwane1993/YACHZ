<script setup>
import { usePage } from '@inertiajs/vue3';

const copy = usePage().props.siteSettings.copy;
</script>

<template>
    <footer class="site-footer">
        <div class="footer-top">
            <a class="wordmark footer-wordmark" href="/">{{ copy.navigation_announcement_brand }}<span>®</span></a>
            <p>{{ copy.navigation_footer_description }}</p>
            <a class="back-top" href="#top">{{ copy.navigation_back_to_top }} <AppArrowIcon direction="up" /></a>
        </div>
        <div class="footer-bottom">
            <span>{{ copy.navigation_copyright }}</span>
            <span>{{ copy.navigation_country_currency }}</span>
            <a href="/suivi">{{ copy.navigation_track_order }}</a>
            <a href="/avis-support">{{ copy.navigation_feedback }}</a>
            <nav class="footer-legal-links" aria-label="Informations légales">
                <a href="/mentions-legales">{{ copy.navigation_footer_mentions }}</a>
                <a href="/conditions-generales-de-vente">{{ copy.navigation_footer_terms }}</a>
                <a href="/politique-de-confidentialite">{{ copy.navigation_footer_privacy }}</a>
                <a href="/a-propos">{{ copy.navigation_footer_about }}</a>
            </nav>
            <a href="/admin/login">{{ copy.navigation_admin }}</a>
        </div>
    </footer>
</template>

<style scoped>
.footer-legal-links {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 14px;
}

.footer-legal-links a {
    white-space: nowrap;
}

@media (max-width: 640px) {
    .footer-legal-links {
        flex-basis: 100%;
    }
}
</style>
