<script setup>
import AdminLayout from '../../../Components/AdminLayout.vue';

defineProps({ customers: { type: Array, required: true } });
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
</script>

<template>
    <AdminLayout title="Clients">
        <section class="admin-panel">
            <div class="admin-panel-heading"><div><h2>Historique des clients</h2><p>Les clients sont regroupés à partir du numéro de téléphone utilisé lors de leurs commandes.</p></div></div>
            <div class="admin-table-wrap"><table><thead><tr><th>Client</th><th>Téléphone / WhatsApp</th><th>Dernière adresse</th><th>Commandes</th><th>Commandes livrées</th><th>Montant livré</th><th>Dernière commande</th></tr></thead><tbody>
                <tr v-for="customer in customers" :key="customer.phone"><td>{{ customer.name }}</td><td>{{ customer.phone }}<small v-if="customer.whatsapp_phone !== customer.phone">WhatsApp : {{ customer.whatsapp_phone }}</small></td><td>{{ customer.city }}, {{ customer.district }}</td><td>{{ customer.orders_count }}</td><td>{{ customer.delivered_count }}</td><td>{{ money(customer.delivered_total) }} XOF</td><td><a :href="`/admin/commandes/${customer.latest_order_id}`">{{ customer.latest_order_number }}</a><small>{{ customer.latest_order_at }}</small></td></tr>
                <tr v-if="!customers.length"><td colspan="7">Aucun client n’a encore passé commande.</td></tr>
            </tbody></table></div>
        </section>
    </AdminLayout>
</template>
