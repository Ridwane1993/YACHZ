<script setup>
import { usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

defineProps({ setups: { type: Array, required: true } });
const copy = usePage().props.siteSettings.copy;
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
</script>

<template>
    <div id="top" class="site-shell"><StoreHeader /><StoreFlash /><main class="store-page setups-page">
        <div class="breadcrumb"><a href="/">{{ copy.navigation_home }}</a><span>/</span><span>{{ copy.setups_breadcrumb }}</span></div>
        <header class="catalog-heading"><div><p class="eyebrow"><span></span>{{ copy.setups_eyebrow }}</p><h1>{{ copy.setups_title }}</h1></div><p>{{ copy.setups_description }}</p></header>
        <div v-if="setups.length" class="setup-card-grid">
            <article v-for="setup in setups" :key="setup.id" class="setup-card"><a :href="`/setups/${setup.slug}`"><div class="setup-card-image"><img :src="setup.image || setup.products[0]?.image" :alt="`Setup ${setup.profile}`" loading="lazy"><span>{{ setup.profile }}</span></div><div class="setup-card-copy"><h2>{{ setup.name }}</h2><p>{{ setup.description }}</p><div class="setup-card-meta"><span>{{ setup.products.length }} produits</span><b>{{ setup.discount_percent }} % de remise</b></div></div></a></article>
        </div>
        <div v-else class="catalog-empty"><p class="eyebrow"><span></span>{{ copy.setups_empty_eyebrow }}</p><h2>{{ copy.setups_empty_title }}</h2><p>{{ copy.setups_empty_description }}</p><a class="button button-dark" href="/boutique">{{ copy.setups_shop_button }} <AppArrowIcon /></a></div>
    </main><StoreFooter /></div>
</template>
