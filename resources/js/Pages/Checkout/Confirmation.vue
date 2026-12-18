<script setup>
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';

defineProps({ order: { type: Object, required: true }, whatsappUrl: { type: String, default: null }, trackingUrl: { type: String, required: true } });
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
</script>

<template>
    <div id="top" class="site-shell">
        <StoreHeader />
        <main class="store-page confirmation-page">
            <div class="confirmation-mark">✓</div>
            <p class="eyebrow"><span></span>COMMANDE ENREGISTRÉE</p>
            <h1>Merci, {{ order.name }}<span>.</span></h1>
            <p class="confirmation-copy">Ta commande <strong>{{ order.number }}</strong> a été enregistrée sur le site. L’équipe YACHZ doit la confirmer avant sa préparation.</p>
            <p class="confirmation-copy">Adresse e-mail enregistrée pour la confirmation : <strong>{{ order.email }}</strong>. Garde le lien de suivi : les coordonnées du livreur y apparaîtront après son affectation.</p>
            <div class="confirmation-card"><div class="confirmation-card-head"><span>RÉCAPITULATIF</span><b>{{ order.number }}</b></div><div v-for="item in order.items" :key="item.name" class="checkout-line"><span>{{ item.quantity }} × {{ item.name }}<small v-if="item.variant">{{ item.variant }}</small></span><b>{{ money(item.total) }} FCFA</b></div><div class="checkout-line"><span>Sous-total</span><b>{{ money(order.subtotal) }} FCFA</b></div><div v-if="order.discount_amount" class="checkout-line"><span>Remise pack</span><b>− {{ money(order.discount_amount) }} FCFA</b></div><div class="checkout-line"><span>Livraison · {{ order.city }}, {{ order.district }}</span><b v-if="order.is_outside_coverage && !order.delivery_quote_confirmed">À confirmer</b><b v-else>{{ order.delivery_fee > 0 ? `${money(order.delivery_fee)} FCFA` : 'Gratuite' }}</b></div><div class="checkout-grand-total"><span>{{ order.is_outside_coverage && !order.delivery_quote_confirmed ? 'Total provisoire · hors livraison' : 'Total à la livraison' }}</span><strong>{{ money(order.total) }} FCFA</strong></div></div>
            <p v-if="order.is_outside_coverage && !order.delivery_quote_confirmed" class="confirmation-note">YACHZ te contactera pour confirmer la possibilité de livraison dans ta ville et ses frais. Le montant affiché est provisoire et n’inclut pas ces frais.</p>
            <p v-else-if="order.is_outside_coverage && !order.is_demo" class="confirmation-copy">Les frais de livraison ont été confirmés. Le montant total de <strong>{{ money(order.total) }} FCFA</strong> est à régler au livreur en {{ order.cod_payment_type === 'mobile_money' ? 'Mobile Money' : 'espèces' }}.</p>
            <p v-else-if="!order.is_demo" class="confirmation-copy">Le montant à régler au livreur est de <strong>{{ money(order.total) }} FCFA</strong>, en {{ order.cod_payment_type === 'mobile_money' ? 'Mobile Money' : 'espèces' }}. La livraison est gratuite à Cotonou, Abomey-Calavi et Porto-Novo.</p>
            <a v-if="whatsappUrl" class="button button-dark" :href="whatsappUrl" target="_blank" rel="noopener">Confirmer aussi sur WhatsApp <span>↗</span></a>
            <p v-else class="confirmation-note">Le numéro WhatsApp officiel n’est pas encore configuré. La commande reste enregistrée dans la base et pourra être traitée depuis l’administration.</p>
            <a class="text-link confirmation-back" :href="trackingUrl">Suivre ma commande <span>→</span></a>
            <a class="text-link confirmation-back" href="/boutique">Retour à la boutique <span>→</span></a>
        </main>
        <StoreFooter />
    </div>
</template>
