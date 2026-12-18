<script setup>
import { useForm } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

const props = defineProps({ products: { type: Array, required: true }, selectedProductId: { type: Number, default: null } });
const form = useForm({ type: props.selectedProductId ? 'review' : 'support', order_number: '', phone: '', product_id: props.selectedProductId ?? '', rating: 5, message: '' });
function submit() { form.post('/avis-support'); }
</script>

<template>
    <div id="top" class="site-shell"><StoreHeader /><StoreFlash /><main class="store-page feedback-page">
        <div class="breadcrumb"><a href="/">Accueil</a><span>/</span><span>Avis et service après-vente</span></div>
        <header class="store-page-heading"><p class="eyebrow"><span></span>À TON ÉCOUTE</p><h1>Ton retour<br><em>compte.</em></h1><p>Vérifie ta commande avec sa référence et le téléphone utilisé, puis laisse un avis ou écris à l’équipe YACHZ.</p></header>
        <form class="feedback-form" @submit.prevent="submit">
            <label class="form-field">Motif<select v-model="form.type"><option value="support">Demande au service après-vente</option><option value="review">Avis sur un produit livré</option></select></label>
            <div class="form-grid"><label class="form-field">Numéro de commande<input v-model="form.order_number" placeholder="YZ-…" required><small v-if="form.errors.order_number">{{ form.errors.order_number }}</small></label><label class="form-field">Téléphone de la commande<input v-model="form.phone" type="tel" required><small v-if="form.errors.phone">{{ form.errors.phone }}</small></label></div>
            <div v-if="form.type === 'review'" class="form-grid"><label class="form-field">Produit acheté<select v-model="form.product_id" required><option disabled value="">Choisir le produit</option><option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }}</option></select><small v-if="form.errors.product_id">{{ form.errors.product_id }}</small></label><label class="form-field">Ta note<select v-model.number="form.rating"><option v-for="rating in [5, 4, 3, 2, 1]" :key="rating" :value="rating">{{ rating }} / 5</option></select><small v-if="form.errors.rating">{{ form.errors.rating }}</small></label></div>
            <label class="form-field">{{ form.type === 'review' ? 'Ton avis' : 'Décris ta demande' }}<textarea v-model="form.message" rows="6" minlength="10" maxlength="3000" required></textarea><small v-if="form.errors.message">{{ form.errors.message }}</small></label>
            <button class="button button-dark" type="submit" :disabled="form.processing">{{ form.processing ? 'Envoi…' : 'Envoyer' }} <span>→</span></button>
            <p class="feedback-privacy">Les avis ne seront publiés qu’après modération. Les avis ne peuvent être déposés que pour une commande livrée et un article acheté.</p>
        </form>
    </main><StoreFooter /></div>
</template>
