<script setup>
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Components/AdminLayout.vue';

defineProps({ requests: { type: Array, required: true } });
const statuses = [['new', 'Nouvelle'], ['contacted', 'Contactée'], ['quoted', 'Devis envoyé'], ['closed', 'Terminée']];
function setStatus(request, status) { useForm({ status }).patch(`/admin/demandes/${request.id}`, { preserveScroll: true }); }
</script>

<template>
    <AdminLayout title="Demandes de devis">
        <section class="admin-panel"><div class="admin-panel-heading"><div><h2>Demandes de services</h2><p>Les demandes reçues via le formulaire sont enregistrées dans MySQL.</p></div></div><div class="admin-table-wrap"><table><thead><tr><th>Client</th><th>Ville</th><th>Service</th><th>Projet</th><th>Statut</th></tr></thead><tbody><tr v-for="request in requests" :key="request.id"><td>{{ request.customer_name }}<small>{{ request.phone }}</small></td><td>{{ request.city }}</td><td>{{ request.service_type }}</td><td class="admin-request-description">{{ request.project_description }}</td><td><select :value="request.status" @change="setStatus(request, $event.target.value)"><option v-for="status in statuses" :key="status[0]" :value="status[0]">{{ status[1] }}</option></select></td></tr><tr v-if="!requests.length"><td colspan="5">Aucune demande reçue.</td></tr></tbody></table></div></section>
    </AdminLayout>
</template>
