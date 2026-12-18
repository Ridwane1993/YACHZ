<script setup>
import { useForm } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

defineProps({ services: { type: Array, required: true }, cities: { type: Array, required: true } });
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
            <div class="breadcrumb"><a href="/">Accueil</a><span>/</span><span>Services sur mesure</span></div>
            <section class="services-hero"><div><p class="eyebrow eyebrow-light"><span></span>YACHZ · PROJETS SUR MESURE</p><h1>On imagine<br>ton <em>espace.</em></h1><p>Du setup clé en main à l’aménagement d’espaces professionnels, les services YACHZ accompagnent les projets de différentes tailles.</p></div><img :src="'/images/products/photo_2026-12-14_19-28-05.webp'" alt="Espace de travail aménagé à domicile"></section>

            <section class="services-offer-grid"><article v-for="(service, index) in services" :key="service" class="services-offer"><span>0{{ index + 1 }}</span><h2>{{ service }}</h2><p>Décris ton besoin et l’équipe pourra étudier une proposition adaptée au projet.</p></article></section>

            <section class="service-process"><p class="eyebrow"><span></span>COMMENT ÇA SE PASSE</p><h2>De l’idée<br>au <em>projet.</em></h2><div class="process-steps"><div><b>01</b><span>Tu nous présentes ton besoin.</span></div><div><b>02</b><span>Tu partages les détails de ton espace.</span></div><div><b>03</b><span>L’équipe étudie ta demande.</span></div><div><b>04</b><span>YACHZ revient vers toi pour la suite.</span></div></div></section>

            <section class="service-request-section"><div class="service-request-copy"><p class="eyebrow eyebrow-light"><span></span>DEMANDE DE DEVIS</p><h2>Parle-nous<br>de ton <em>projet.</em></h2><p>Décris ton espace et le service souhaité. Ta demande sera transmise à l’équipe YACHZ.</p></div><form class="service-request-form" @submit.prevent="submit"><label class="form-field">Nom complet<input v-model="form.customer_name" autocomplete="name" required><small v-if="form.errors.customer_name">{{ form.errors.customer_name }}</small></label><label class="form-field">Téléphone<input v-model="form.phone" type="tel" autocomplete="tel" required><small v-if="form.errors.phone">{{ form.errors.phone }}</small></label><div class="form-grid"><label class="form-field">Ville<select v-model="form.city" required><option disabled value="">Choisir une ville</option><option v-for="city in cities" :key="city">{{ city }}</option></select><small v-if="form.errors.city">{{ form.errors.city }}</small></label><label class="form-field">Service<select v-model="form.service_type" required><option disabled value="">Choisir un service</option><option v-for="service in services" :key="service">{{ service }}</option></select><small v-if="form.errors.service_type">{{ form.errors.service_type }}</small></label></div><label class="form-field">Décris ton projet<textarea v-model="form.project_description" rows="5" minlength="20" maxlength="3000" required></textarea><small v-if="form.errors.project_description">{{ form.errors.project_description }}</small></label><button class="button button-white" type="submit" :disabled="form.processing">{{ form.processing ? 'Enregistrement…' : 'Envoyer ma demande' }} <span>→</span></button></form></section>
        </main>
        <StoreFooter />
    </div>
</template>
