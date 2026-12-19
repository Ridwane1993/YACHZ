<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

const props = defineProps({
    products: { type: Array, required: true },
    selectedProductId: { type: Number, default: null },
    prefilledOrder: { type: Object, default: null },
});
const copy = usePage().props.siteSettings.copy;
const form = useForm({
    type: props.selectedProductId ? 'review' : 'support',
    order_number: props.prefilledOrder?.order_number ?? '',
    phone: props.prefilledOrder?.phone ?? '',
    product_id: props.selectedProductId ?? '',
    rating: 5,
    message: '',
    media: [],
});
function submit() { form.post('/avis-support', { forceFormData: true }); }
</script>

<template>
    <div id="top" class="site-shell"><StoreHeader /><StoreFlash /><main class="store-page feedback-page">
        <div class="breadcrumb"><a href="/">{{ copy.navigation_home }}</a><span>/</span><span>{{ copy.avis_breadcrumb }}</span></div>
        <header class="store-page-heading"><p class="eyebrow"><span></span>{{ copy.avis_eyebrow }}</p><h1>{{ copy.avis_title }}</h1><p>{{ copy.avis_description }}</p></header>
        <form class="feedback-form" @submit.prevent="submit">
            <label class="form-field">{{ copy.avis_reason_label }}<select v-model="form.type"><option value="support">{{ copy.avis_support_option }}</option><option value="review">{{ copy.avis_review_option }}</option></select></label>
            <div class="form-grid"><label class="form-field">{{ copy.avis_order_label }}<input v-model="form.order_number" :placeholder="copy.avis_order_placeholder" required><small v-if="form.errors.order_number">{{ form.errors.order_number }}</small></label><label class="form-field">{{ copy.avis_phone_label }}<input v-model="form.phone" type="tel" required><small v-if="form.errors.phone">{{ form.errors.phone }}</small></label></div>
            <div v-if="form.type === 'review'" class="form-grid"><label class="form-field">{{ copy.avis_product_label }}<select v-model="form.product_id" required><option disabled value="">{{ copy.avis_product_placeholder }}</option><option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }}</option></select><small v-if="form.errors.product_id">{{ form.errors.product_id }}</small></label><label class="form-field">{{ copy.avis_rating_label }}<select v-model.number="form.rating"><option v-for="rating in [5, 4, 3, 2, 1]" :key="rating" :value="rating">{{ rating }} / 5</option></select><small v-if="form.errors.rating">{{ form.errors.rating }}</small></label></div>
            <label class="form-field">{{ form.type === 'review' ? copy.avis_message_review : copy.avis_message_support }}<textarea v-model="form.message" rows="6" minlength="10" maxlength="3000" required></textarea><small v-if="form.errors.message">{{ form.errors.message }}</small></label>
            <label v-if="form.type === 'review'" class="form-field">{{ 'Photos ou vidéos (facultatif)' }}<input type="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime" multiple @change="form.media = Array.from($event.target.files || [])"><small>Jusqu’à 3 fichiers, 10 Mo chacun. Formats acceptés : JPG, PNG, WebP, MP4, WebM ou MOV.</small><small v-for="(file, index) in form.media" :key="`${file.name}-${index}`">{{ file.name }}</small><small v-if="form.errors.media">{{ form.errors.media }}</small><small v-if="form.errors['media.0']">{{ form.errors['media.0'] }}</small><small v-if="form.errors['media.1']">{{ form.errors['media.1'] }}</small><small v-if="form.errors['media.2']">{{ form.errors['media.2'] }}</small></label>
            <button class="button button-dark" type="submit" :disabled="form.processing">{{ form.processing ? copy.avis_processing : copy.avis_submit }} <AppArrowIcon /></button>
            <p class="feedback-privacy">{{ copy.avis_privacy }}</p>
        </form>
    </main><StoreFooter /></div>
</template>
