<script setup>
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Components/AdminLayout.vue';

defineProps({ feedback: { type: Array, required: true } });
const statuses = {
    new: 'Nouveau', in_progress: 'En cours', approved: 'Publié', rejected: 'Refusé', resolved: 'Résolu', closed: 'Fermé',
};
const options = (item) => item.type === 'review'
    ? ['new', 'approved', 'rejected']
    : ['new', 'in_progress', 'resolved', 'closed'];

function save(item, status) {
    useForm({ status }).patch(`/admin/avis-support/${item.id}`, { preserveScroll: true });
}
</script>

<template>
    <AdminLayout title="Avis et SAV">
        <section class="admin-panel">
            <div class="admin-panel-heading"><div><h2>Retours clients</h2><p>Les avis ne sont visibles sur la boutique qu’après validation.</p></div></div>
            <div class="admin-table-wrap"><table><thead><tr><th>Type</th><th>Client / commande</th><th>Produit / note</th><th>Message et médias</th><th>Statut</th></tr></thead><tbody>
                <tr v-for="item in feedback" :key="item.id">
                    <td>{{ item.type === 'review' ? 'Avis produit' : 'SAV' }}</td>
                    <td>{{ item.customer_name }}<small>{{ item.order?.order_number }} · {{ item.phone }}</small></td>
                    <td>{{ item.product?.name || '—' }}<small v-if="item.rating">{{ '★'.repeat(item.rating) }}</small></td>
                    <td class="admin-feedback-message"><p>{{ item.message }}</p><div v-if="item.media?.length" class="admin-feedback-media"><template v-for="(attachment, index) in item.media" :key="index"><a v-if="attachment.type === 'image'" :href="attachment.url" target="_blank" rel="noopener noreferrer"><img :src="attachment.url" :alt="`Photo envoyée par ${item.customer_name}`" loading="lazy"></a><video v-else controls preload="metadata"><source :src="attachment.url" :type="attachment.mime_type">La lecture de cette vidéo n’est pas prise en charge.</video></template></div></td>
                    <td><select :value="item.status" @change="save(item, $event.target.value)"><option v-for="status in options(item)" :key="status" :value="status">{{ statuses[status] }}</option></select></td>
                </tr>
                <tr v-if="!feedback.length"><td colspan="5">Aucun avis ou demande SAV pour le moment.</td></tr>
            </tbody></table></div>
        </section>
    </AdminLayout>
</template>
