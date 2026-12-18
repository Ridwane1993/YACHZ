<script setup>
import { router, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AdminLayout from '../../../Components/AdminLayout.vue';

const props = defineProps({ couriers: { type: Array, required: true }, collections: { type: Array, required: true } });
const editableCouriers = ref([]);
watch(() => props.couriers, (couriers) => { editableCouriers.value = couriers.map((courier) => ({ ...courier })); }, { immediate: true });
const courierForm = useForm({ name: '', phone: '' });
const money = (amount) => new Intl.NumberFormat('fr-FR').format(Number(amount ?? 0));

function createCourier() {
    courierForm.post('/admin/livraisons/livreurs', { preserveScroll: true, onSuccess: () => courierForm.reset() });
}

function saveCourier(courier) {
    useForm({ name: courier.name, phone: courier.phone, is_active: courier.is_active })
        .put(`/admin/livraisons/livreurs/${courier.id}`, { preserveScroll: true });
}
</script>

<template>
    <AdminLayout title="Livraisons">
        <section class="admin-panel">
            <div class="admin-panel-heading"><div><h2>Encaissements à la livraison</h2><p>Montants des commandes COD confirmées comme encaissées par le livreur.</p></div></div>
            <div class="admin-table-wrap"><table><thead><tr><th>Livreur</th><th>Commandes encaissées</th><th>Espèces (XOF)</th><th>Mobile Money (XOF)</th><th>Total (XOF)</th></tr></thead><tbody>
                <tr v-for="entry in collections" :key="`${entry.courier_id}-${entry.courier_name}`"><td>{{ entry.courier_name }}</td><td>{{ entry.orders_count }}</td><td>{{ money(entry.cash_amount) }}</td><td>{{ money(entry.mobile_money_amount) }}</td><td>{{ money(entry.amount) }}</td></tr>
                <tr v-if="!collections.length"><td colspan="5">Aucun encaissement enregistré.</td></tr>
            </tbody></table></div>
        </section>

        <section class="admin-panel">
            <div class="admin-panel-heading"><div><h2>Livreurs</h2><p>Les livreurs actifs peuvent être affectés aux commandes depuis leur fiche.</p></div></div>
            <form class="delivery-create-form courier-create-form" @submit.prevent="createCourier">
                <label class="form-field">Nom du livreur<input v-model="courierForm.name" required maxlength="120"><small v-if="courierForm.errors.name">{{ courierForm.errors.name }}</small></label>
                <label class="form-field">Téléphone<input v-model="courierForm.phone" type="tel" required maxlength="30"><small v-if="courierForm.errors.phone">{{ courierForm.errors.phone }}</small></label>
                <button class="button button-dark" type="submit" :disabled="courierForm.processing">Ajouter un livreur <span>+</span></button>
            </form>
            <div class="admin-table-wrap"><table><thead><tr><th>Nom</th><th>Téléphone</th><th>Actif</th><th>Actions</th></tr></thead><tbody>
                <tr v-for="courier in editableCouriers" :key="courier.id"><td><input v-model="courier.name" class="delivery-inline-input"></td><td><input v-model="courier.phone" class="delivery-inline-input"></td><td><input v-model="courier.is_active" type="checkbox" :aria-label="`Livreur actif ${courier.name}`"></td><td><div class="admin-product-actions"><button class="admin-text-button" type="button" @click="saveCourier(courier)">Enregistrer</button><button class="admin-text-button account-revoke" type="button" @click="router.delete(`/admin/livraisons/livreurs/${courier.id}`, { preserveScroll: true })">Supprimer</button></div></td></tr>
                <tr v-if="!editableCouriers.length"><td colspan="4">Aucun livreur enregistré.</td></tr>
            </tbody></table></div>
        </section>
    </AdminLayout>
</template>
