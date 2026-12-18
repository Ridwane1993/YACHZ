<script setup>
import { usePage } from '@inertiajs/vue3';

const copy = usePage().props.siteSettings.copy;
</script>

<template>
    <footer class="site-footer">
        <div class="footer-top">
            <a class="wordmark footer-wordmark" href="/">{{ copy.navigation_announcement_brand }}<span>®</span></a>
            <p>{{ copy.navigation_footer_description }}</p>
            <a class="back-top" href="#top">{{ copy.navigation_back_to_top }} <span aria-hidden="true">↑</span></a>
        </div>
        <div class="footer-bottom">
            <span>{{ copy.navigation_copyright }}</span>
            <span>{{ copy.navigation_country_currency }}</span>
            <a href="/suivi">{{ copy.navigation_track_order }}</a>
            <a href="/avis-support">{{ copy.navigation_feedback }}</a>
            <a href="/admin/login">{{ copy.navigation_admin }}</a>
        </div>
    </footer>
</template>
