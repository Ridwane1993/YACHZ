<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const menuOpen = ref(false);
const page = usePage();
const copy = page.props.siteSettings.copy;
</script>

<template>
    <div class="announcement-bar">
        <span>{{ copy.navigation_announcement_brand }}</span>
        <p>{{ page.props.siteSettings?.announcement }}</p>
        <Link :href="page.props.siteSettings?.announcement_url || '/services'">{{ page.props.siteSettings?.announcement_cta }} <AppArrowIcon direction="up-right" /></Link>
    </div>
    <header class="site-header">
        <Link class="wordmark" href="/" :aria-label="copy.navigation_home_aria">{{ copy.navigation_announcement_brand }}<span>®</span></Link>
        <button class="menu-toggle" type="button" :aria-expanded="menuOpen" aria-controls="store-navigation" @click="menuOpen = !menuOpen">
            <span class="sr-only">{{ menuOpen ? copy.navigation_close_menu : copy.navigation_open_menu }}</span>
            <span></span><span></span>
        </button>
        <nav id="store-navigation" class="main-navigation" :class="{ 'is-open': menuOpen }" :aria-label="copy.navigation_main_label">
            <Link href="/boutique?category=bureaux" @click="menuOpen = false">{{ copy.navigation_bureaux }}</Link>
            <Link href="/boutique?category=chaises" @click="menuOpen = false">{{ copy.navigation_chaises }}</Link>
            <Link href="/boutique?category=accessoires" @click="menuOpen = false">{{ copy.navigation_accessoires }}</Link>
            <Link href="/setups" @click="menuOpen = false">{{ copy.navigation_setups }}</Link>
            <Link href="/services" @click="menuOpen = false">{{ copy.navigation_services }}</Link>
        </nav>
        <Link class="header-link cart-link" href="/panier" :aria-label="copy.navigation_view_cart">
            {{ copy.navigation_cart }} <span class="cart-count">{{ page.props.cartCount ?? 0 }}</span>
        </Link>
    </header>
</template>
