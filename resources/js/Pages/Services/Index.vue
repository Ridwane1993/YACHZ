<script setup>
import { useForm } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

defineProps({ services: { type: Array, required: true }, offers: { type: Array, required: true }, cities: { type: Array, required: true } });
const copy = usePage().props.siteSettings.copy;
const form = useForm({ customer_name: '', phone: '', city: '', service_type: '', project_description: '' });

function submit() {
    form.post('/services/demande', { preserveScroll: true, onSuccess: () => form.reset() });
}
</script>

<template>
    <div id="top" class="site-shell">
        <StoreHeader />
        <StoreFlash />
        <main class="store-page services-page">
            <div class="breadcrumb"><a href="/">{{ copy.navigation_home }}</a><span>/</span><span>{{ copy.services_breadcrumb }}</span></div>
            <section class="services-hero"><div><p class="eyebrow eyebrow-light"><span></span>{{ copy.services_eyebrow }}</p><h1>{{ copy.services_title }}</h1><p>{{ copy.services_description }}</p></div><img :src="copy.services_hero_image" :alt="copy.services_hero_image_alt"></section>

            <section class="services-offer-grid"><article v-for="(service, index) in offers" :key="service.title" class="services-offer"><span>0{{ index + 1 }}</span><h2>{{ service.title }}</h2><p>{{ service.description }}</p></article></section>

            <section class="service-process"><p class="eyebrow"><span></span>{{ copy.services_process_eyebrow }}</p><h2>{{ copy.services_process_title }}</h2><div class="process-steps"><div><b>01</b><span>{{ copy.services_process_step_1 }}</span></div><div><b>02</b><span>{{ copy.services_process_step_2 }}</span></div><div><b>03</b><span>{{ copy.services_process_step_3 }}</span></div><div><b>04</b><span>{{ copy.services_process_step_4 }}</span></div></div></section>

            <section class="service-request-section"><div class="service-request-copy"><p class="eyebrow eyebrow-light"><span></span>{{ copy.services_request_eyebrow }}</p><h2>{{ copy.services_request_title }}</h2><p>{{ copy.services_request_description }}</p></div><form class="service-request-form" @submit.prevent="submit"><label class="form-field">{{ copy.services_name_label }}<input v-model="form.customer_name" autocomplete="name" required><small v-if="form.errors.customer_name">{{ form.errors.customer_name }}</small></label><label class="form-field">{{ copy.services_phone_label }}<input v-model="form.phone" type="tel" autocomplete="tel" required><small v-if="form.errors.phone">{{ form.errors.phone }}</small></label><div class="form-grid"><label class="form-field">{{ copy.services_city_label }}<select v-model="form.city" required><option disabled value="">{{ copy.services_city_placeholder }}</option><option v-for="city in cities" :key="city">{{ city }}</option></select><small v-if="form.errors.city">{{ form.errors.city }}</small></label><label class="form-field">{{ copy.services_service_label }}<select v-model="form.service_type" required><option disabled value="">{{ copy.services_service_placeholder }}</option><option v-for="service in services" :key="service">{{ service }}</option></select><small v-if="form.errors.service_type">{{ form.errors.service_type }}</small></label></div><label class="form-field">{{ copy.services_project_label }}<textarea v-model="form.project_description" rows="5" minlength="20" maxlength="3000" required></textarea><small v-if="form.errors.project_description">{{ form.errors.project_description }}</small></label><button class="button button-white" type="submit" :disabled="form.processing">{{ form.processing ? 'Enregistrement…' : copy.services_submit }} <AppArrowIcon /></button></form></section>
        </main>
        <StoreFooter />
    </div>
</template>
