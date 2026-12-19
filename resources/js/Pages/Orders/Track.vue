<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';

const props = defineProps({ order: { type: Object, default: null }, searched: { type: Boolean, required: true }, filters: { type: Object, required: true } });
const copy = usePage().props.siteSettings.copy;
const form = useForm({ ...props.filters });
const statusLabels = { awaiting_payment: copy.suivi_status_awaiting_payment, awaiting_confirmation: copy.suivi_status_awaiting_confirmation, paid: copy.suivi_status_paid, preparing: copy.suivi_status_preparing, out_for_delivery: copy.suivi_status_out_for_delivery, delivered: copy.suivi_status_delivered, cancelled: copy.suivi_status_cancelled };
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
function reviewLink(item) {
    const query = new URLSearchParams({
        product_id: String(item.product_id),
        token: props.filters.token,
    });

    return `/avis-support?${query.toString()}`;
}
function submit() { form.get('/suivi', { preserveState: true, preserveScroll: true }); }
</script>

<template>
    <div id="top" class="site-shell">
        <StoreHeader />
        <main class="store-page tracking-page">
            <div class="breadcrumb"><a href="/">{{ copy.navigation_home }}</a><span>/</span><span>{{ copy.suivi_breadcrumb }}</span></div>
            <header class="store-page-heading"><p class="eyebrow"><span></span>{{ copy.suivi_eyebrow }}</p><h1>{{ copy.suivi_title }}</h1><p>{{ copy.suivi_description }}</p></header>
            <form class="tracking-form" @submit.prevent="submit">
                <label class="form-field">{{ copy.suivi_token_label }}<input v-model="form.token" type="text" autocomplete="off" autocapitalize="off" spellcheck="false" maxlength="36" required></label>
                <button class="button button-dark" type="submit">{{ copy.suivi_search }} <AppArrowIcon /></button>
            </form>
            <div v-if="searched && !order" class="tracking-result">{{ copy.suivi_not_found }}</div>
            <section v-if="order" class="tracking-result tracking-order">
                <div class="admin-panel-heading"><div><p class="eyebrow"><span></span>{{ order.number }}</p><h2>{{ statusLabels[order.status] ?? order.status }}</h2></div><span>{{ order.created_at }}</span></div>
                <div v-for="item in order.items" :key="item.name" class="checkout-line"><span>{{ item.quantity }} × {{ item.name }}<small v-if="item.variant">{{ item.variant }}</small></span></div>
                <div class="checkout-line"><span>{{ order.is_outside_coverage ? copy.suivi_delivery : copy.suivi_free_delivery }} · {{ order.city }}, {{ order.district }}</span><b v-if="order.is_outside_coverage && !order.delivery_quote_confirmed">{{ copy.suivi_fee_to_confirm }}</b><b v-else>{{ order.delivery_fee > 0 ? `${money(order.delivery_fee)} FCFA` : copy.confirmation_free_delivery }}</b></div>
                <div class="checkout-grand-total"><span>{{ order.is_outside_coverage && !order.delivery_quote_confirmed ? copy.suivi_provisional_total : copy.suivi_total_due }}</span><strong>{{ money(order.total) }} FCFA</strong></div>
                <p v-if="order.is_outside_coverage && !order.delivery_quote_confirmed" class="tracking-payment">{{ copy.suivi_outside_note }}</p>
                <p v-else-if="!order.is_demo" class="tracking-payment">{{ copy.suivi_payment_note.replace('{method}', order.cod_payment_type === 'mobile_money' ? copy.commande_mobile_money : copy.commande_cash) }}</p>
                <div v-if="order.courier" class="tracking-courier"><b>{{ copy.suivi_courier }}</b><span>{{ order.courier.name }}</span><a :href="`tel:${order.courier.phone}`">{{ order.courier.phone }}</a></div>
                <p v-if="order.delivered_at" class="tracking-delivered">{{ copy.suivi_delivered_on.replace('{date}', order.delivered_at) }}</p>
                <div v-if="order.status === 'delivered' && order.review_items?.length" class="tracking-review">
                    <p>Votre commande a été livrée. Partagez votre avis sur les produits reçus :</p>
                    <div class="tracking-review-actions">
                        <a v-for="item in order.review_items" :key="item.product_id" class="button button-dark" :href="reviewLink(item)">
                            Donner mon avis sur {{ item.name }} <AppArrowIcon />
                        </a>
                    </div>
                </div>
            </section>
        </main>
        <StoreFooter />
    </div>
</template>