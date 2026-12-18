<script setup>
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

defineProps({ setups: { type: Array, required: true } });
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
</script>

<template>
    <div id="top" class="site-shell"><StoreHeader /><StoreFlash /><main class="store-page setups-page">
        <div class="breadcrumb"><a href="/">Accueil</a><span>/</span><span>Setups</span></div>
        <header class="catalog-heading"><div><p class="eyebrow"><span></span>CHOISIS TON UNIVERS</p><h1>Des setups<br><em>par profil.</em></h1></div><p>Des compositions proposées par l’équipe YACHZ. Choisis un profil pour découvrir les produits du pack et sa remise.</p></header>
        <div v-if="setups.length" class="setup-card-grid">
            <article v-for="setup in setups" :key="setup.id" class="setup-card"><a :href="`/setups/${setup.slug}`"><div class="setup-card-image"><img :src="setup.image || setup.products[0]?.image" :alt="`Setup ${setup.profile}`" loading="lazy"><span>{{ setup.profile }}</span></div><div class="setup-card-copy"><h2>{{ setup.name }}</h2><p>{{ setup.description }}</p><div class="setup-card-meta"><span>{{ setup.products.length }} produits</span><b>{{ setup.discount_percent }} % de remise</b></div></div></a></article>
        </div>
        <div v-else class="catalog-empty"><p class="eyebrow"><span></span>BIENTÔT DISPONIBLE</p><h2>Les premiers setups<br><em>se préparent.</em></h2><p>L’équipe YACHZ ajoutera les compositions et les produits conseillés ici.</p><a class="button button-dark" href="/boutique">Voir la boutique <span>→</span></a></div>
    </main><StoreFooter /></div>
</template>
