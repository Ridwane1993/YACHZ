<script setup>
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Components/AdminLayout.vue';

const props = defineProps({ orders: { type: Array, required: true }, statusOptions: { type: Object, required: true } });
const statuses = [
    ['awaiting_payment', 'En attente de paiement'], ['awaiting_confirmation', 'À confirmer'], ['paid', 'Payée'],
    ['preparing', 'En préparation'], ['out_for_delivery', 'En livraison'], ['delivered', 'Livrée'], ['cancelled', 'Annulée'],
];
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
const dateTime = (value) => value
    ? new Intl.DateTimeFormat('fr-FR', { timeZone: 'Africa/Porto-Novo', day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: false }).format(new Date(value))
    : '—';
function whatsappNumber(phone) {
    let digits = String(phone ?? '').replace(/\D/g, '');
    if (digits.startsWith('00')) digits = digits.slice(2);
    else if (digits.startsWith('0') && digits.length === 10) digits = `229${digits}`;
    else if (digits.length === 8) digits = `22901${digits}`;
    return digits;
}
function setStatus(order, status) { useForm({ status }).patch(`/admin/commandes/${order.id}`, { preserveScroll: true }); }
function availableStatuses(order) {
    const options = props.statusOptions[order.status] ?? [];
    return order.is_outside_coverage && !order.delivery_quote_confirmed
        ? options.filter((status) => !['preparing', 'out_for_delivery', 'delivered'].includes(status))
        : options;
}
</script>

<template>
    <AdminLayout title="Commandes">
        <section class="admin-panel"><div class="admin-panel-heading"><div><h2>Dernières commandes</h2><p>Classées de la plus récente à la plus ancienne. Les commandes hors Cotonou, Abomey-Calavi et Porto-Novo nécessitent une confirmation des frais de livraison.</p></div></div><div class="admin-table-wrap"><table><thead><tr><th>Référence</th><th>Date et heure</th><th>Client</th><th>Ville / quartier</th><th>Total</th><th>Produits commandés</th><th>Statut</th></tr></thead><tbody><tr v-for="order in props.orders" :key="order.id"><td><a :href="`/admin/commandes/${order.id}`">{{ order.order_number }}</a></td><td>{{ dateTime(order.created_at) }}</td><td><strong>{{ order.customer_name }}</strong><div v-if="order.phone" class="admin-order-contact-actions"><a class="admin-order-phone" :href="`tel:${order.phone}`">{{ order.phone }}</a><a :href="`https://wa.me/${whatsappNumber(order.phone)}`" target="_blank" rel="noopener noreferrer" :aria-label="`Contacter ${order.customer_name} sur WhatsApp`">WhatsApp <AppArrowIcon direction="up-right" /></a></div><small v-else>Numéro non renseigné</small></td><td>{{ order.city }} / {{ order.district }}<small v-if="order.is_outside_coverage && !order.delivery_quote_confirmed" class="field-error">Hors zone · livraison à confirmer</small></td><td>{{ money(order.total) }} XOF<small v-if="order.is_outside_coverage && !order.delivery_quote_confirmed">Hors frais de livraison</small></td><td><small v-for="item in order.items" :key="item.id">{{ item.quantity }} × {{ item.product_name }}</small></td><td><select :value="order.status" @change="setStatus(order, $event.target.value)"><option v-for="status in availableStatuses(order)" :key="status" :value="status">{{ statuses.find((item) => item[0] === status)?.[1] ?? status }}</option></select></td></tr><tr v-if="!props.orders.length"><td colspan="7">Aucune commande enregistrée.</td></tr></tbody></table></div></section>
    </AdminLayout>
</template>
