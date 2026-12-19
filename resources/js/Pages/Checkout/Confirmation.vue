<script setup>
import { usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';

const props = defineProps({ order: { type: Object, required: true }, whatsappUrl: { type: String, default: null }, trackingUrl: { type: String, required: true } });
const copy = usePage().props.siteSettings.copy;
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
const thankYou = (name) => copy.confirmation_thank_you.replace('{customer}', name);
const paymentMethod = props.order.cod_payment_type === 'mobile_money' ? copy.commande_mobile_money : copy.commande_cash;
const deliveryConfirmed = copy.confirmation_delivery_confirmed
    .replace('{amount}', money(props.order.total))
    .replace('{method}', paymentMethod);
const freeDeliveryNote = copy.confirmation_free_delivery_note
    .replace('{amount}', money(props.order.total))
    .replace('{method}', paymentMethod);
</script>

<template>
    <div id="top" class="site-shell">
        <StoreHeader />
        <main class="store-page confirmation-page">
            <div class="confirmation-mark">✓</div>
            <p class="eyebrow"><span></span>{{ copy.confirmation_eyebrow }}</p>
            <h1>{{ thankYou(order.name) }}</h1>
            <p class="confirmation-copy">{{ copy.confirmation_copy_1.replace('{number}', order.number) }}</p>
            <p class="confirmation-copy">{{ copy.confirmation_copy_2.replace('{email}', order.email) }}</p>
            <div class="confirmation-card"><div class="confirmation-card-head"><span>{{ copy.confirmation_summary }}</span><b>{{ order.number }}</b></div><div v-for="item in order.items" :key="item.name" class="checkout-line"><span>{{ item.quantity }} × {{ item.name }}<small v-if="item.variant">{{ item.variant }}</small></span><b>{{ money(item.total) }} FCFA</b></div><div class="checkout-line"><span>{{ copy.commande_subtotal }}</span><b>{{ money(order.subtotal) }} FCFA</b></div><div v-if="order.discount_amount" class="checkout-line"><span>{{ copy.confirmation_discount_label }}</span><b>− {{ money(order.discount_amount) }} FCFA</b></div><div class="checkout-line"><span>{{ copy.commande_delivery }} · {{ order.city }}, {{ order.district }}</span><b v-if="order.is_outside_coverage && !order.delivery_quote_confirmed">{{ copy.confirmation_delivery_to_confirm }}</b><b v-else>{{ order.delivery_fee > 0 ? `${money(order.delivery_fee)} FCFA` : copy.confirmation_free_delivery }}</b></div><div class="checkout-grand-total"><span>{{ order.is_outside_coverage && !order.delivery_quote_confirmed ? copy.confirmation_provisional_total : copy.confirmation_total_due }}</span><strong>{{ money(order.total) }} FCFA</strong></div></div>
            <p v-if="order.is_outside_coverage && !order.delivery_quote_confirmed" class="confirmation-note">{{ copy.confirmation_outside_note }}</p>
            <p v-else-if="order.is_outside_coverage && !order.is_demo" class="confirmation-copy">{{ deliveryConfirmed }}</p>
            <p v-else-if="!order.is_demo" class="confirmation-copy">{{ freeDeliveryNote }}</p>
            <a v-if="whatsappUrl" class="button button-dark" :href="whatsappUrl" target="_blank" rel="noopener">{{ copy.confirmation_whatsapp }} <AppArrowIcon direction="up-right" /></a>
            <p v-else class="confirmation-note">{{ copy.confirmation_whatsapp_unavailable }}</p>
            <a class="text-link confirmation-back" :href="trackingUrl">{{ copy.confirmation_track }} <AppArrowIcon /></a>
            <a class="text-link confirmation-back" href="/boutique">{{ copy.confirmation_back_to_shop }} <AppArrowIcon /></a>
        </main>
        <StoreFooter />
    </div>
</template>
