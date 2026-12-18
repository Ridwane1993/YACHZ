<script setup>
import { useForm } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';

const props = defineProps({ order: { type: Object, default: null }, searched: { type: Boolean, required: true }, filters: { type: Object, required: true } });
const form = useForm({ ...props.filters });
const statusLabels = { awaiting_payment: 'En attente de paiement', awaiting_confirmation: 'À confirmer par l’équipe', paid: 'Payée', preparing: 'En préparation', out_for_delivery: 'En livraison', delivered: 'Livrée', cancelled: 'Annulée' };
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
function submit() { form.get('/suivi', { preserveState: true, preserveScroll: true }); }
</script>

<template>
    <div id="top" class="site-shell">
        <StoreHeader />
        <main class="store-page tracking-page">
            <div class="breadcrumb"><a href="/">Accueil</a><span>/</span><span>Suivi de commande</span></div>
            <header class="store-page-heading"><p class="eyebrow"><span></span>TON SUIVI</p><h1>Où en est<br>ta commande<span> ?</span></h1><p>Utilise le lien sécurisé reçu par e-mail ou saisis le jeton de suivi de ta commande.</p></header>
            <form class="tracking-form" @submit.prevent="submit">
                <label class="form-field">Jeton de suivi<input v-model="form.token" type="text" autocomplete="off" autocapitalize="off" spellcheck="false" maxlength="36" required></label>
                <button class="button button-dark" type="submit">Rechercher <span>→</span></button>
            </form>
            <div v-if="searched && !order" class="tracking-result">Aucune commande trouvée avec ce jeton. Vérifie le lien reçu par e-mail puis réessaie.</div>
            <section v-if="order" class="tracking-result tracking-order">
                <div class="admin-panel-heading"><div><p class="eyebrow"><span></span>{{ order.number }}</p><h2>{{ statusLabels[order.status] ?? order.status }}</h2></div><span>{{ order.created_at }}</span></div>
                <div v-for="item in order.items" :key="item.name" class="checkout-line"><span>{{ item.quantity }} × {{ item.name }}<small v-if="item.variant">{{ item.variant }}</small></span></div>
                <div class="checkout-line"><span>{{ order.is_outside_coverage ? 'Livraison' : 'Livraison gratuite' }} · {{ order.city }}, {{ order.district }}</span><b v-if="order.is_outside_coverage && !order.delivery_quote_confirmed">Frais à confirmer</b><b v-else>{{ order.delivery_fee > 0 ? `${money(order.delivery_fee)} FCFA` : 'Gratuite' }}</b></div>
                <div class="checkout-grand-total"><span>{{ order.is_outside_coverage && !order.delivery_quote_confirmed ? 'Total provisoire · hors livraison' : 'Total à régler à la livraison' }}</span><strong>{{ money(order.total) }} FCFA</strong></div>
                <p v-if="order.is_outside_coverage && !order.delivery_quote_confirmed" class="tracking-payment">YACHZ te contactera pour confirmer la possibilité de livraison et ses frais. Le montant affiché n’inclut pas encore ces frais.</p>
                <p v-else-if="!order.is_demo" class="tracking-payment">Le montant est à régler au livreur en {{ order.cod_payment_type === 'mobile_money' ? 'Mobile Money' : 'espèces' }}.</p>
                <div v-if="order.courier" class="tracking-courier"><b>Livreur affecté</b><span>{{ order.courier.name }}</span><a :href="`tel:${order.courier.phone}`">{{ order.courier.phone }}</a></div>
                <p v-if="order.delivered_at" class="tracking-delivered">Commande livrée le {{ order.delivered_at }}</p>
            </section>
        </main>
        <StoreFooter />
    </div>
</template>