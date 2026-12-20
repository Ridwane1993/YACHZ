<script setup>
import AdminLayout from '../../../Components/AdminLayout.vue';
import { router } from '@inertiajs/vue3';

defineProps({ products: { type: Array, required: true } });
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);

function deleteProduct(product) {
    if (window.confirm(`Supprimer définitivement le produit « ${product.name} » ?`)) {
        router.delete(`/admin/produits/${product.id}`, { preserveScroll: true });
    }
}
</script>

<template>
    <AdminLayout title="Produits et stocks">
        <section class="admin-panel"><div class="admin-panel-heading"><div><h2>Catalogue</h2><p>Gère les fiches produits, les prix et les stocks de la boutique.</p></div><a class="button button-dark" href="/admin/produits/creer">Ajouter un produit <span>+</span></a></div><div class="admin-table-wrap"><table><thead><tr><th>Produit</th><th>Catégorie</th><th>Prix (XOF)</th><th>Stock</th><th>Visibilité</th><th>Actions</th></tr></thead><tbody><tr v-for="product in products" :key="product.id"><td><a :href="`/admin/produits/${product.id}/modifier`">{{ product.name }}</a></td><td>{{ product.category }}</td><td>{{ money(product.price) }}</td><td>{{ product.stock }}</td><td>{{ product.is_active ? 'Visible' : 'Masqué' }}</td><td><div class="admin-product-actions"><a class="admin-text-button" :href="`/admin/produits/${product.id}/modifier`">Modifier</a><button class="admin-text-button" type="button" @click="router.patch(`/admin/produits/${product.id}/visibilite`)">{{ product.is_active ? 'Masquer' : 'Publier' }}</button><button class="admin-text-button account-revoke" type="button" @click="deleteProduct(product)">Supprimer</button></div></td></tr><tr v-if="!products.length"><td colspan="6">Aucun produit.</td></tr></tbody></table></div></section>
    </AdminLayout>
</template>
