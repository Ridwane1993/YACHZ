<script setup>
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Components/AdminLayout.vue';

const props = defineProps({ setup: { type: Object, default: null }, profiles: { type: Array, required: true }, products: { type: Array, required: true } });
const form = useForm({
    name: props.setup?.name ?? '',
    profile: props.setup?.profile ?? '',
    description: props.setup?.description ?? '',
    discount_percent: props.setup?.discount_percent ?? 0,
    image: null,
    items: props.setup?.items?.length ? props.setup.items.map((item) => ({ ...item })) : [{ product_id: '', quantity: 1 }, { product_id: '', quantity: 1 }],
    is_active: props.setup?.is_active ?? true,
});
const imagePreview = computed(() => form.image ? URL.createObjectURL(form.image) : props.setup?.image_path ?? null);

function addItem() {
    if (form.items.length < 15) form.items.push({ product_id: '', quantity: 1 });
}

function removeItem(index) {
    if (form.items.length > 1) form.items.splice(index, 1);
}

function submit() {
    const url = props.setup ? `/admin/setups/${props.setup.id}` : '/admin/setups';
    form.transform((data) => ({ ...data, ...(props.setup ? { _method: 'put' } : {}) }));
    form.post(url, { forceFormData: true });
}
</script>

<template>
    <AdminLayout :title="setup ? 'Modifier un setup' : 'Créer un setup'">
        <form class="admin-panel admin-setup-form" @submit.prevent="submit">
            <div class="account-form-grid">
                <label class="form-field">Nom du setup<input v-model="form.name" maxlength="180" required><small v-if="form.errors.name">{{ form.errors.name }}</small></label>
                <label class="form-field">Profil<select v-model="form.profile" required><option disabled value="">Choisir un profil</option><option v-for="profile in profiles" :key="profile" :value="profile">{{ profile }}</option></select><small v-if="form.errors.profile">{{ form.errors.profile }}</small></label>
                <label class="form-field form-field-wide">Description<textarea v-model="form.description" rows="3" maxlength="5000"></textarea><small v-if="form.errors.description">{{ form.errors.description }}</small></label>
                <label class="form-field">Remise du pack (%)<input v-model.number="form.discount_percent" type="number" min="0" max="50" required><small v-if="form.errors.discount_percent">{{ form.errors.discount_percent }}</small></label>
                <label class="form-field form-field-wide">Image du setup<input type="file" accept="image/jpeg,image/png,image/webp" @input="form.image = $event.target.files?.[0] ?? null"><small>JPEG, PNG ou WebP, 5 Mo maximum.</small><small v-if="form.errors.image">{{ form.errors.image }}</small></label>
                <img v-if="imagePreview" class="admin-image-preview" :src="imagePreview" alt="Aperçu de l’image du setup">
            </div>
            <div class="setup-items-heading"><h2>Produits du setup</h2><button class="admin-text-button" type="button" @click="addItem">+ Ajouter un produit</button></div>
            <small v-if="form.errors.items" class="field-error">{{ form.errors.items }}</small>
            <div v-for="(item, index) in form.items" :key="index" class="setup-item-row">
                <label class="form-field">Produit<select v-model="item.product_id" required><option disabled value="">Choisir un produit</option><option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }} · {{ product.category }} · stock {{ product.stock }}</option></select></label>
                <label class="form-field">Quantité<input v-model.number="item.quantity" type="number" min="1" max="10" required></label>
                <button class="admin-text-button account-revoke" type="button" :disabled="form.items.length <= 1" @click="removeItem(index)">Retirer</button>
            </div>
            <label class="admin-checkbox"><input v-model="form.is_active" type="checkbox">Afficher sur le site</label>
            <div class="admin-form-actions"><a href="/admin/setups">Annuler</a><button class="button button-dark" type="submit" :disabled="form.processing">{{ form.processing ? 'Enregistrement…' : 'Enregistrer le setup' }} <AppArrowIcon /></button></div>
        </form>
    </AdminLayout>
</template>
