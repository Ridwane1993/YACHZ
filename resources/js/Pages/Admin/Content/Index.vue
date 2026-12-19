<script setup>
import { onBeforeUnmount, reactive } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Components/AdminLayout.vue';

const props = defineProps({
    settings: { type: Object, required: true },
    copyGroups: { type: Array, required: true },
});

const copyGroups = props.copyGroups.map((group) => ({
    ...group,
    fields: group.fields.filter((field) => field.key !== 'accueil_project_link'),
}));

const form = useForm({
    announcement: props.settings.announcement,
    announcement_cta: props.settings.announcement_cta,
    announcement_url: props.settings.announcement_url,
    club_eyebrow: props.settings.club_eyebrow,
    club_title: props.settings.club_title,
    club_description: props.settings.club_description,
    club_button_label: props.settings.club_button_label,
    club_button_url: props.settings.club_button_url,
    whatsapp_number: props.settings.whatsapp_number,
    copy: { ...props.settings.copy },
    slides: props.settings.slides.map((slide) => ({ ...slide })),
    uploads: {},
    slide_uploads: [],
});

const previews = reactive({});

function chooseImage(key, event) {
    const file = event.target.files?.[0] ?? null;
    if (previews[key]) URL.revokeObjectURL(previews[key]);
    form.uploads[key] = file;
    previews[key] = file ? URL.createObjectURL(file) : null;
}

function chooseSlideImage(index, event) {
    const file = event.target.files?.[0] ?? null;
    const key = `slide_${index}`;
    if (previews[key]) URL.revokeObjectURL(previews[key]);
    form.slide_uploads[index] = file;
    previews[key] = file ? URL.createObjectURL(file) : null;
}

function imagePreview(key) {
    return previews[key] || form.copy[key];
}

function slidePreview(index) {
    return previews[`slide_${index}`] || form.slides[index].image;
}

function save() {
    form.post('/admin/contenus', { forceFormData: true, preserveScroll: true });
}

onBeforeUnmount(() => Object.values(previews).forEach((preview) => {
    if (preview) URL.revokeObjectURL(preview);
}));
</script>

<template>
    <AdminLayout title="Contenus du site">
        <form class="admin-panel admin-content-form" @submit.prevent="save">
            <div class="admin-panel-heading">
                <div>
                    <h2>Bandeau et club WhatsApp</h2>
                    <p>Les changements sont visibles sur le site après enregistrement.</p>
                </div>
            </div>
            <div class="account-form-grid">
                <label class="form-field form-field-wide">Texte du bandeau<input v-model="form.announcement" maxlength="180"><small v-if="form.errors.announcement">{{ form.errors.announcement }}</small></label>
                <label class="form-field">Libellé du lien du bandeau<input v-model="form.announcement_cta" maxlength="80"><small v-if="form.errors.announcement_cta">{{ form.errors.announcement_cta }}</small></label>
                <label class="form-field">Destination du lien<input v-model="form.announcement_url" maxlength="255" placeholder="/services ou https://…"><small v-if="form.errors.announcement_url">{{ form.errors.announcement_url }}</small></label>
                <label class="form-field">Petit titre du club<input v-model="form.club_eyebrow" maxlength="80"><small v-if="form.errors.club_eyebrow">{{ form.errors.club_eyebrow }}</small></label>
                <label class="form-field">Titre du club<input v-model="form.club_title" maxlength="180"><small v-if="form.errors.club_title">{{ form.errors.club_title }}</small></label>
                <label class="form-field form-field-wide">Description du club<textarea v-model="form.club_description" rows="3" maxlength="600"></textarea><small v-if="form.errors.club_description">{{ form.errors.club_description }}</small></label>
                <label class="form-field">Texte du bouton du club<input v-model="form.club_button_label" maxlength="80"><small v-if="form.errors.club_button_label">{{ form.errors.club_button_label }}</small></label>
                <label class="form-field">Lien du bouton du club<input v-model="form.club_button_url" maxlength="255"><small v-if="form.errors.club_button_url">{{ form.errors.club_button_url }}</small></label>
                <label class="form-field">Numéro WhatsApp YACHZ<input v-model="form.whatsapp_number" type="tel" maxlength="30" placeholder="Indicatif pays et numéro"><small v-if="form.errors.whatsapp_number">{{ form.errors.whatsapp_number }}</small></label>
            </div>

            <div class="admin-panel-heading content-slides-heading">
                <div>
                    <h2>Diapositives d’accueil</h2>
                    <p>Modifie les textes et téléverse une image pour remplacer la photo actuelle.</p>
                </div>
            </div>
            <div class="account-form-grid">
                <label class="form-field form-field-wide">Texte du deuxième bouton (commun aux diapositives)<input v-model="form.copy.accueil_project_link" maxlength="80"><small v-if="form.errors['copy.accueil_project_link']">{{ form.errors['copy.accueil_project_link'] }}</small></label>
            </div>
            <article v-for="(slide, index) in form.slides" :key="index" class="content-slide-card">
                <h3>Diapositive 0{{ index + 1 }}</h3>
                <div class="account-form-grid">
                    <label class="form-field">Petit titre<input v-model="slide.eyebrow" maxlength="100"><small v-if="form.errors[`slides.${index}.eyebrow`]">{{ form.errors[`slides.${index}.eyebrow`] }}</small></label>
                    <label class="form-field">Titre principal<input v-model="slide.title" maxlength="180"><small v-if="form.errors[`slides.${index}.title`]">{{ form.errors[`slides.${index}.title`] }}</small></label>
                    <label class="form-field form-field-wide">Description<textarea v-model="slide.description" rows="2" maxlength="400"></textarea><small v-if="form.errors[`slides.${index}.description`]">{{ form.errors[`slides.${index}.description`] }}</small></label>
                    <label class="form-field">Texte alternatif<input v-model="slide.alt" maxlength="180"></label>
                    <label class="form-field">Texte du bouton<input v-model="slide.cta" maxlength="80"></label>
                    <label class="form-field form-field-wide">Destination du bouton<input v-model="slide.href" maxlength="255"><small v-if="form.errors[`slides.${index}.href`]">{{ form.errors[`slides.${index}.href`] }}</small></label>
                    <label class="form-field form-field-wide">Remplacer la photo<input type="file" accept="image/jpeg,image/png,image/webp" @input="chooseSlideImage(index, $event)"><small>JPEG, PNG ou WebP, 5 Mo maximum.</small><small v-if="form.errors[`slide_uploads.${index}`]">{{ form.errors[`slide_uploads.${index}`] }}</small></label>
                    <img class="admin-image-preview content-image-preview" :src="slidePreview(index)" :alt="slide.alt">
                </div>
            </article>

            <div v-for="(group, index) in copyGroups" :key="group.title" class="content-group-wrap">
                <details class="content-group" :open="index === 0">
                    <summary>{{ group.title }}<span aria-hidden="true">+</span></summary>
                    <div class="account-form-grid">
                        <template v-for="field in group.fields" :key="field.key">
                            <label v-if="field.type === 'image'" class="form-field form-field-wide">
                                {{ field.label }}
                                <input type="file" accept="image/jpeg,image/png,image/webp" @input="chooseImage(field.key, $event)">
                                <small>JPEG, PNG ou WebP, 5 Mo maximum.</small>
                                <small v-if="form.errors[`copy.${field.key}`]">{{ form.errors[`copy.${field.key}`] }}</small>
                                <small v-if="form.errors[`uploads.${field.key}`]">{{ form.errors[`uploads.${field.key}`] }}</small>
                                <img class="admin-image-preview content-image-preview" :src="imagePreview(field.key)" :alt="field.label">
                            </label>
                            <label v-else class="form-field" :class="{ 'form-field-wide': field.type === 'textarea' }">
                                {{ field.label }}
                                <textarea v-if="field.type === 'textarea'" v-model="form.copy[field.key]" rows="3" :maxlength="field.maxLength"></textarea>
                                <input v-else v-model="form.copy[field.key]" :maxlength="field.maxLength">
                                <small v-if="form.errors[`copy.${field.key}`]">{{ form.errors[`copy.${field.key}`] }}</small>
                            </label>
                        </template>
                    </div>
                </details>
            </div>

            <div class="admin-form-actions">
                <button class="button button-dark" type="submit" :disabled="form.processing">{{ form.processing ? 'Enregistrement…' : 'Enregistrer les contenus' }} <AppArrowIcon /></button>
            </div>
        </form>
    </AdminLayout>
</template>
