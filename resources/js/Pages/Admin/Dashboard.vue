<script setup>
import AdminLayout from '../../Components/AdminLayout.vue';

defineProps({ counts: { type: Object, required: true }, orders: { type: Array, required: true }, serviceRequests: { type: Array, required: true } });
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
const orderStatusLabels = {
    awaiting_payment: 'En attente de paiement',
    awaiting_confirmation: 'À confirmer',
    paid: 'Payée',
    preparing: 'En préparation',
    out_for_delivery: 'En livraison',
    delivered: 'Livrée',
    cancelled: 'Annulée',
};
const requestStatusLabels = { new: 'Nouvelle', contacted: 'Contactée', quoted: 'Devis envoyé', closed: 'Clôturée' };
</script>

<template>
    <AdminLayout title="Vue d’ensemble">
        <section class="admin-metrics"><article><span>Produits</span><strong>{{ counts.products }}</strong></article><article><span>Catégories</span><strong>{{ counts.categories }}</strong></article><article><span>Commandes</span><strong>{{ counts.orders }}</strong></article><article><span>Demandes à traiter</span><strong>{{ counts.requests }}</strong></article></section>
        <section class="admin-panel"><div class="admin-panel-heading"><h2>Commandes récentes</h2><a href="/admin/commandes">Toutes les commandes <AppArrowIcon /></a></div><div class="admin-table-wrap"><table><thead><tr><th>Référence</th><th>Client</th><th>Total</th><th>Statut</th></tr></thead><tbody><tr v-for="order in orders" :key="order.id"><td>{{ order.order_number }}</td><td>{{ order.customer_name }}</td><td>{{ money(order.total) }} XOF</td><td><span class="admin-status">{{ orderStatusLabels[order.status] || order.status }}</span></td></tr><tr v-if="!orders.length"><td colspan="4">Aucune commande enregistrée.</td></tr></tbody></table></div></section>
        <section class="admin-panel"><div class="admin-panel-heading"><h2>Demandes de devis</h2><a href="/admin/demandes">Toutes les demandes <AppArrowIcon /></a></div><div class="admin-table-wrap"><table><thead><tr><th>Nom</th><th>Service</th><th>Ville</th><th>Statut</th></tr></thead><tbody><tr v-for="request in serviceRequests" :key="request.id"><td>{{ request.customer_name }}</td><td>{{ request.service_type }}</td><td>{{ request.city }}</td><td>{{ requestStatusLabels[request.status] || request.status }}</td></tr><tr v-if="!serviceRequests.length"><td colspan="4">Aucune demande reçue.</td></tr></tbody></table></div></section>
    </AdminLayout>
</template>
