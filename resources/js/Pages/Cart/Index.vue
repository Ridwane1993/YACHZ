<script setup>
import { router, useForm, usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

const props = defineProps({ items: { type: Array, required: true }, subtotal: { type: Number, required: true }, bundleDiscount: { type: Object, required: true } });
const copy = usePage().props.siteSettings.copy;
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
            <div class="breadcrumb"><a href="/">{{ copy.navigation_home }}</a><span>/</span><span>{{ copy.panier_breadcrumb }}</span></div>
            <header class="store-page-heading"><p class="eyebrow"><span></span>{{ copy.panier_eyebrow }}</p><h1>{{ copy.panier_title }}</h1><p>{{ copy.panier_description }}</p></header>

            <div v-if="items.length" class="cart-layout">
                <div class="cart-items">
                    <article v-for="item in items" :key="item.id" class="cart-item">
                        <a :href="`/produits/${item.slug}`" class="cart-item-image"><img :src="item.image" :alt="item.name"></a>
                        <div class="cart-item-content"><a :href="`/produits/${item.slug}`"><h2>{{ item.name }}</h2></a><p>{{ money(item.price) }} {{ copy.panier_unit }}</p><p v-if="item.options?.color || item.options?.size" class="cart-item-option">{{ [item.options.color, item.options.size].filter(Boolean).join(' · ') }}</p><p v-if="item.assembly" class="cart-item-option">{{ copy.panier_assembly }} · {{ money(item.assembly_price) }} FCFA</p><label class="quantity-control">{{ copy.panier_quantity }} <select :value="item.quantity" @change="setQuantity(item, Number($event.target.value))"><option v-for="count in Math.min(item.stock, 10)" :key="count" :value="count">{{ count }}</option></select></label></div>
                        <div class="cart-item-total"><strong>{{ money(item.line_total) }} FCFA</strong><button type="button" @click="removeItem(item)">{{ copy.panier_remove }}</button></div>
                    </article>
                </div>
                <aside class="cart-summary"><p class="eyebrow"><span></span>{{ copy.panier_summary }}</p><div><span>{{ copy.panier_subtotal }}</span><b>{{ money(subtotal) }} FCFA</b></div><div v-if="bundleDiscount.amount"><span>{{ copy.commande_discount_label }} · {{ bundleDiscount.name }}</span><b>− {{ money(bundleDiscount.amount) }} FCFA</b></div><div><span>{{ copy.panier_delivery }}</span><b>{{ copy.panier_free_delivery }}</b></div><div class="cart-total"><span>{{ copy.panier_provisional_total }}</span><b>{{ money(provisionalTotal()) }} FCFA</b></div><a class="button button-dark" href="/commande">{{ copy.panier_continue }} <AppArrowIcon /></a><p>{{ copy.panier_delivery_note }}</p></aside>
            </div>

            <div v-else class="cart-empty"><p class="eyebrow"><span></span>{{ copy.panier_empty_eyebrow }}</p><h2>{{ copy.panier_empty_title }}</h2><a class="button button-dark" href="/boutique">{{ copy.panier_shop_button }} <AppArrowIcon /></a></div>
        </main>
        <StoreFooter />
    </div>
</template>
