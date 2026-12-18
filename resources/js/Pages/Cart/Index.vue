<script setup>
import { router, useForm } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

const props = defineProps({ items: { type: Array, required: true }, subtotal: { type: Number, required: true }, bundleDiscount: { type: Object, required: true } });
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
const provisionalTotal = () => props.subtotal - props.bundleDiscount.amount;
const quantityForm = (quantity) => useForm({ quantity });

function setQuantity(item, quantity) {
    quantityForm(quantity).patch(`/panier/${item.id}`, { preserveScroll: true });
}

function removeItem(item) {
    router.delete(`/panier/${item.id}`, { preserveScroll: true });
}
</script>

<template>
    <div id="top" class="site-shell">
        <StoreHeader />
        <StoreFlash />
        <main class="store-page cart-page">
            <div class="breadcrumb"><a href="/">Accueil</a><span>/</span><span>Panier</span></div>
            <header class="store-page-heading"><p class="eyebrow"><span></span>TA SÉLECTION</p><h1>Ton panier<span>.</span></h1><p>Les montants sont recalculés côté serveur avant l’enregistrement de la commande.</p></header>

            <div v-if="items.length" class="cart-layout">
                <div class="cart-items">
                    <article v-for="item in items" :key="item.id" class="cart-item">
                        <a :href="`/produits/${item.slug}`" class="cart-item-image"><img :src="item.image" :alt="item.name"></a>
                        <div class="cart-item-content"><a :href="`/produits/${item.slug}`"><h2>{{ item.name }}</h2></a><p>{{ money(item.price) }} FCFA / unité</p><p v-if="item.options?.color || item.options?.size" class="cart-item-option">{{ [item.options.color, item.options.size].filter(Boolean).join(' · ') }}</p><p v-if="item.assembly" class="cart-item-option">Montage à domicile · {{ money(item.assembly_price) }} FCFA</p><label class="quantity-control">Quantité <select :value="item.quantity" @change="setQuantity(item, Number($event.target.value))"><option v-for="count in Math.min(item.stock, 10)" :key="count" :value="count">{{ count }}</option></select></label></div>
                        <div class="cart-item-total"><strong>{{ money(item.line_total) }} FCFA</strong><button type="button" @click="removeItem(item)">Retirer</button></div>
                    </article>
                </div>
                <aside class="cart-summary"><p class="eyebrow"><span></span>RÉCAPITULATIF</p><div><span>Sous-total</span><b>{{ money(subtotal) }} FCFA</b></div><div v-if="bundleDiscount.amount"><span>Remise · {{ bundleDiscount.name }}</span><b>− {{ money(bundleDiscount.amount) }} FCFA</b></div><div><span>Livraison</span><b>Gratuite dans les villes couvertes</b></div><div class="cart-total"><span>Total provisoire</span><b>{{ money(provisionalTotal()) }} FCFA</b></div><a class="button button-dark" href="/commande">Continuer la commande <span>→</span></a><p>Livraison gratuite à Cotonou, Abomey-Calavi et Porto-Novo. Pour une autre ville, disponibilité et frais seront confirmés par YACHZ avant validation.</p></aside>
            </div>

            <div v-else class="cart-empty"><p class="eyebrow"><span></span>RIEN POUR L’INSTANT</p><h2>Ton panier<br><em>est vide.</em></h2><a class="button button-dark" href="/boutique">Découvrir la boutique <span>→</span></a></div>
        </main>
        <StoreFooter />
    </div>
</template>
