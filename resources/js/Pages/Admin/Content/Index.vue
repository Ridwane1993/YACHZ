<script setup>
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Components/AdminLayout.vue';

const props = defineProps({ settings: { type: Object, required: true } });
const form = useForm({
    ...props.settings,
    slides: props.settings.slides.map((slide) => ({ ...slide })),
});

function save() {
    form.put('/admin/contenus', { preserveScroll: true });
}
</script>

<template>
    <AdminLayout title="Contenus du site">
        <form class="admin-panel admin-content-form" @submit.prevent="save">
            <div class="admin-panel-heading"><div><h2>Bandeau et club WhatsApp</h2><p>Les changements sont visibles sur le site après enregistrement.</p></div></div>
            <div class="account-form-grid">
                <label class="form-field form-field-wide">Texte du bandeau<input v-model="form.announcement" maxlength="180"><small v-if="form.errors.announcement">{{ form.errors.announcement }}</small></label>
                <label class="form-field">Libellé du lien du bandeau<input v-model="form.announcement_cta" maxlength="80"></label>
                <label class="form-field">Destination du lien<input v-model="form.announcement_url" maxlength="255" placeholder="/services ou https://…"></label>
                <label class="form-field">Petit titre du club<input v-model="form.club_eyebrow" maxlength="80"></label>
                <label class="form-field">Titre du club<input v-model="form.club_title" maxlength="180"></label>
                <label class="form-field form-field-wide">Description du club<textarea v-model="form.club_description" rows="3" maxlength="600"></textarea></label>
                <label class="form-field">Texte du bouton du club<input v-model="form.club_button_label" maxlength="80"></label>
                <label class="form-field">Lien du bouton du club<input v-model="form.club_button_url" maxlength="255" placeholder="Lien d’invitation WhatsApp"></label>
                <label class="form-field">Numéro WhatsApp YACHZ<input v-model="form.whatsapp_number" type="tel" maxlength="30" placeholder="Indicatif pays et numéro"></label>
            </div>
            <div class="admin-panel-heading content-slides-heading"><div><h2>Diapositives d’accueil</h2><p>Les trois diapositives du carrousel peuvent être modifiées ici. Utilise un chemin d’image du site ou une URL complète.</p></div></div>
            <article v-for="(slide, index) in form.slides" :key="index" class="content-slide-card">
                <h3>Diapositive 0{{ index + 1 }}</h3>
                <div class="account-form-grid">
                    <label class="form-field">Petit titre<input v-model="slide.eyebrow" maxlength="100"></label>
                    <label class="form-field">Titre principal<input v-model="slide.title" maxlength="180"></label>
                    <label class="form-field form-field-wide">Description<textarea v-model="slide.description" rows="2" maxlength="400"></textarea></label>
                    <label class="form-field form-field-wide">Chemin ou URL de l’image<input v-model="slide.image" maxlength="2048"></label>
                    <label class="form-field">Texte alternatif<input v-model="slide.alt" maxlength="180"></label>
                    <label class="form-field">Texte du bouton<input v-model="slide.cta" maxlength="80"></label>
                    <label class="form-field form-field-wide">Destination du bouton<input v-model="slide.href" maxlength="255"></label>
                </div>
            </article>
            <div class="admin-form-actions"><button class="button button-dark" type="submit" :disabled="form.processing">{{ form.processing ? 'Enregistrement…' : 'Enregistrer les contenus' }} <span>→</span></button></div>
        </form>
    </AdminLayout>
</template>
