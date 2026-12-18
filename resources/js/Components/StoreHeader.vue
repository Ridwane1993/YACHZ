<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const menuOpen = ref(false);
const page = usePage();
</script>

<template>
    <div class="announcement-bar">
        <span>YACHZ</span>
        <p>{{ page.props.siteSettings?.announcement }}</p>
        <Link :href="page.props.siteSettings?.announcement_url || '/services'">{{ page.props.siteSettings?.announcement_cta }} <span aria-hidden="true">↗</span></Link>
    </div>
    <header class="site-header">
        <Link class="wordmark" href="/" aria-label="YACHZ, accueil">YACHZ<span>®</span></Link>
        <button class="menu-toggle" type="button" :aria-expanded="menuOpen" aria-controls="store-navigation" @click="menuOpen = !menuOpen">
            <span class="sr-only">{{ menuOpen ? 'Fermer le menu' : 'Ouvrir le menu' }}</span>
            <span></span><span></span>
        </button>
        <nav id="store-navigation" class="main-navigation" :class="{ 'is-open': menuOpen }" aria-label="Navigation principale">
            <Link href="/boutique?category=bureaux" @click="menuOpen = false">Bureaux</Link>
            <Link href="/boutique?category=chaises" @click="menuOpen = false">Chaises</Link>
            <Link href="/boutique?category=accessoires" @click="menuOpen = false">Accessoires</Link>
            <Link href="/setups" @click="menuOpen = false">Setups</Link>
            <Link href="/services" @click="menuOpen = false">Services sur mesure</Link>
        </nav>
        <Link class="header-link cart-link" href="/panier" aria-label="Voir le panier">
            Panier <span class="cart-count">{{ page.props.cartCount ?? 0 }}</span>
        </Link>
    </header>
</template>
