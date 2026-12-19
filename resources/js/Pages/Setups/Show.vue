<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

const props = defineProps({ setup: { type: Object, required: true } });
const copy = usePage().props.siteSettings.copy;
const form = useForm({});
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
const discount = Math.floor(props.setup.total * props.setup.discount_percent / 100);
const discountLabel = copy.setups_discount.replace('{percent}', props.setup.discount_percent);

function addToCart() {
    form.post(`/setups/${props.setup.slug}/panier`);
}
</script>

<template>
    <div id="top" class="site-shell"><StoreHeader /><StoreFlash /><main class="store-page setup-detail-page">
        <div class="breadcrumb"><a href="/">{{ copy.navigation_home }}</a><span>/</span><a href="/setups">{{ copy.setups_detail_breadcrumb }}</a><span>/</span><span>{{ setup.name }}</span></div>
        <header class="setup-detail-heading"><div><p class="eyebrow"><span></span>{{ setup.profile }}</p><h1>{{ setup.name }}<span>.</span></h1><p>{{ setup.description }}</p></div><img v-if="setup.image" :src="setup.image" :alt="`Composition ${setup.name}`"></header>
        <section class="admin-panel public-setup-products"><div class="admin-panel-heading"><div><h2>{{ copy.setups_products_title }}</h2><p>{{ copy.setups_products_description }}</p></div></div><div class="setup-product-lines"><article v-for="product in setup.products" :key="product.id"><img :src="product.image" :alt="product.name" loading="lazy"><div><a :href="`/produits/${product.slug}`">{{ product.name }}</a><small>{{ product.category }} · {{ copy.setups_quantity_label }} {{ product.quantity }}</small></div><b>{{ money(product.price * product.quantity) }} XOF</b></article></div><div class="setup-price-summary"><div><span>{{ copy.setups_subtotal }}</span><b>{{ money(setup.total) }} XOF</b></div><div v-if="setup.discount_percent"><span>{{ discountLabel }}</span><b>− {{ money(discount) }} XOF</b></div><div class="setup-price-final"><span>{{ copy.setups_estimated_total }}</span><strong>{{ money(setup.total - discount) }} XOF</strong></div><small>{{ copy.setups_delivery_note }}</small></div><p v-if="form.errors.setup" class="field-error">{{ form.errors.setup }}</p><button class="button button-dark" type="button" :disabled="form.processing || setup.products.some((product) => product.stock < product.quantity)" @click="addToCart">{{ form.processing ? copy.setups_processing : copy.setups_add_to_cart }} <AppArrowIcon /></button></section>
    </main><StoreFooter /></div>
</template>
