<script setup>
import { router } from '@inertiajs/vue3';
import AdminLayout from '../../../Components/AdminLayout.vue';

defineProps({ setups: { type: Array, required: true } });
</script>

<template>
    <AdminLayout title="Setups et packs">
        <section class="admin-panel">
            <div class="admin-panel-heading"><div><h2>Setups conseillés</h2><p>Chaque setup doit contenir un bureau et une chaise. Le prix et la remise du pack sont recalculés côté serveur.</p></div><a class="button button-dark" href="/admin/setups/creer">Créer un setup <span>+</span></a></div>
            <div class="admin-table-wrap"><table><thead><tr><th>Nom</th><th>Profil</th><th>Produits</th><th>Remise</th><th>Visibilité</th><th>Actions</th></tr></thead><tbody>
                <tr v-for="setup in setups" :key="setup.id"><td><a :href="`/admin/setups/${setup.id}/modifier`">{{ setup.name }}</a></td><td>{{ setup.profile }}</td><td>{{ setup.products_count }}</td><td>{{ setup.discount_percent }} %</td><td>{{ setup.is_active ? 'Visible' : 'Masqué' }}</td><td><div class="admin-product-actions"><a class="admin-text-button" :href="`/admin/setups/${setup.id}/modifier`">Modifier</a><button class="admin-text-button" type="button" @click="router.patch(`/admin/setups/${setup.id}/visibilite`)">{{ setup.is_active ? 'Masquer' : 'Publier' }}</button></div></td></tr>
                <tr v-if="!setups.length"><td colspan="6">Aucun setup défini. Crée les premiers packs après avoir complété le catalogue.</td></tr>
            </tbody></table></div>
        </section>
    </AdminLayout>
</template>
