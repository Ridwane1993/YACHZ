<script setup>
import { useForm } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

const props = defineProps({ setup: { type: Object, required: true } });
const form = useForm({});
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
const discount = Math.floor(props.setup.total * props.setup.discount_percent / 100);

function addToCart() {
    form.post(`/setups/${props.setup.slug}/panier`);
}
</script>

<template>
    <div id="top" class="site-shell"><StoreHeader /><StoreFlash /><main class="store-page setup-detail-page">
        <div class="breadcrumb"><a href="/">Accueil</a><span>/</span><a href="/setups">Setups</a><span>/</span><span>{{ setup.name }}</span></div>
        <header class="setup-detail-heading"><div><p class="eyebrow"><span></span>{{ setup.profile }}</p><h1>{{ setup.name }}<span>.</span></h1><p>{{ setup.description }}</p></div><img v-if="setup.image" :src="setup.image" :alt="`Composition ${setup.name}`"></header>
        <section class="admin-panel public-setup-products"><div class="admin-panel-heading"><div><h2>Dans ce setup</h2><p>Les stocks et les prix sont revérifiés côté serveur lors de l’ajout au panier.</p></div></div><div class="setup-product-lines"><article v-for="product in setup.products" :key="product.id"><img :src="product.image" :alt="product.name" loading="lazy"><div><a :href="`/produits/${product.slug}`">{{ product.name }}</a><small>{{ product.category }} · Quantité : {{ product.quantity }}</small></div><b>{{ money(product.price * product.quantity) }} XOF</b></article></div><div class="setup-price-summary"><div><span>Sous-total des produits</span><b>{{ money(setup.total) }} XOF</b></div><div v-if="setup.discount_percent"><span>Remise du pack ({{ setup.discount_percent }} %)</span><b>− {{ money(discount) }} XOF</b></div><div class="setup-price-final"><span>Total estimé</span><strong>{{ money(setup.total - discount) }} XOF</strong></div><small>Livraison gratuite à Cotonou, Abomey-Calavi et Porto-Novo. Pour une autre ville, disponibilité et frais à confirmer.</small></div><p v-if="form.errors.setup" class="field-error">{{ form.errors.setup }}</p><button class="button button-dark" type="button" :disabled="form.processing || setup.products.some((product) => product.stock < product.quantity)" @click="addToCart">{{ form.processing ? 'Ajout…' : 'Ajouter le setup au panier' }} <span>→</span></button></section>
    </main><StoreFooter /></div>
</template>
