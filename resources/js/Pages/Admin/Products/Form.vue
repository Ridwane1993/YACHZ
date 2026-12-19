<script setup>
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Components/AdminLayout.vue';

const props = defineProps({ categories: { type: Array, required: true }, product: { type: Object, default: null } });
const form = useForm({ category_id: props.product?.category_id ?? '', name: props.product?.name ?? '', short_description: props.product?.short_description ?? '', description: props.product?.description ?? '', price: props.product?.price ?? 0, stock: props.product?.stock ?? 0, image: null, is_active: props.product?.is_active ?? true, colors_text: (props.product?.options?.colors ?? []).join(', '), sizes_text: (props.product?.options?.sizes ?? []).join(', '), usages_text: (props.product?.usages ?? []).join(', '), highlights_text: (props.product?.highlights ?? []).join('\n'), dimensions: props.product?.dimensions ?? '', box_contents: props.product?.box_contents ?? '', assembly_video_url: props.product?.assembly_video_url ?? '', assembly_available: props.product?.assembly_available ?? false, assembly_price: props.product?.assembly_price ?? 0 });
const imagePreview = computed(() => form.image ? URL.createObjectURL(form.image) : props.product?.image_path ?? null);

function submit() {
    const url = props.product ? `/admin/produits/${props.product.id}` : '/admin/produits';
    form.transform((data) => ({
        ...data,
        ...(props.product ? { _method: 'put' } : {}),
        options: {
            colors: data.colors_text.split(',').map((value) => value.trim()).filter(Boolean),
            sizes: data.sizes_text.split(',').map((value) => value.trim()).filter(Boolean),
        },
        usages: data.usages_text.split(',').map((value) => value.trim()).filter(Boolean),
        highlights: data.highlights_text.split('\n').map((value) => value.trim()).filter(Boolean),
    }));
    form.post(url, { forceFormData: true });
}
</script>

<template>
    <AdminLayout :title="product ? 'Modifier un produit' : 'Ajouter un produit'">
        <form class="admin-panel admin-product-form" @submit.prevent="submit">
            <div class="form-grid"><label class="form-field form-field-wide">Nom du produit<input v-model="form.name" required maxlength="180"><small v-if="form.errors.name">{{ form.errors.name }}</small></label><label class="form-field">Catégorie<select v-model="form.category_id" required><option disabled value="">Choisir</option><option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option></select><small v-if="form.errors.category_id">{{ form.errors.category_id }}</small></label><label class="form-field">Prix en XOF<input v-model.number="form.price" type="number" min="0" required><small v-if="form.errors.price">{{ form.errors.price }}</small></label><label class="form-field">Quantité en stock<input v-model.number="form.stock" type="number" min="0" required><small v-if="form.errors.stock">{{ form.errors.stock }}</small></label><label class="form-field form-field-wide">Description courte<input v-model="form.short_description" maxlength="280"><small v-if="form.errors.short_description">{{ form.errors.short_description }}</small></label><label class="form-field form-field-wide">Description<textarea v-model="form.description" rows="5"></textarea></label><label class="form-field form-field-wide">Points forts (un par ligne)<textarea v-model="form.highlights_text" rows="4" placeholder="Ex. Réglable en hauteur"></textarea><small v-if="form.errors.highlights">{{ form.errors.highlights }}</small></label><label class="form-field">Dimensions<input v-model="form.dimensions" maxlength="255" placeholder="Ex. 120 × 60 × 75 cm"><small v-if="form.errors.dimensions">{{ form.errors.dimensions }}</small></label><label class="form-field">Usages (séparés par des virgules)<input v-model="form.usages_text" placeholder="Télétravail, Gaming"><small v-if="form.errors.usages">{{ form.errors.usages }}</small></label><label class="form-field form-field-wide">Contenu du carton<textarea v-model="form.box_contents" rows="3"></textarea><small v-if="form.errors.box_contents">{{ form.errors.box_contents }}</small></label><label class="form-field form-field-wide">Couleurs disponibles (séparées par des virgules)<input v-model="form.colors_text" placeholder="Noir, Blanc"><small v-if="form.errors.options">{{ form.errors.options }}</small></label><label class="form-field form-field-wide">Tailles disponibles (séparées par des virgules)<input v-model="form.sizes_text" placeholder="120 cm, 140 cm"><small v-if="form.errors.options">{{ form.errors.options }}</small></label><label class="form-field form-field-wide">Lien vers la vidéo de montage<input v-model="form.assembly_video_url" type="url" placeholder="https://…"><small v-if="form.errors.assembly_video_url">{{ form.errors.assembly_video_url }}</small></label><label class="admin-checkbox"><input v-model="form.assembly_available" type="checkbox">Proposer le montage à domicile</label><label class="form-field">Prix du montage (XOF)<input v-model.number="form.assembly_price" type="number" min="0" required><small v-if="form.errors.assembly_price">{{ form.errors.assembly_price }}</small></label><label class="form-field form-field-wide">Photo principale<input type="file" accept="image/jpeg,image/png,image/webp" :required="!product" @input="form.image = $event.target.files[0]"><small v-if="form.errors.image">{{ form.errors.image }}</small></label><img v-if="imagePreview" class="admin-image-preview" :src="imagePreview" alt="Aperçu de la photo"><label class="admin-checkbox"><input v-model="form.is_active" type="checkbox">Produit visible dans la boutique</label></div>            <div class="admin-form-actions"><a href="/admin/produits">Annuler</a><button class="button button-dark" type="submit" :disabled="form.processing">{{ form.processing ? 'Enregistrement…' : 'Enregistrer' }} <AppArrowIcon /></button></div>
        </form>
    </AdminLayout>
</template>
