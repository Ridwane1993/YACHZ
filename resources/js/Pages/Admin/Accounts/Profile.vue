<script setup>
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Components/AdminLayout.vue';

const props = defineProps({ user: { type: Object, required: true } });
const form = useForm({ name: props.user.name, email: props.user.email, current_password: '', new_password: '', new_password_confirmation: '' });

function updateProfile() {
    form.put('/admin/compte', {
        preserveScroll: true,
        onSuccess: () => form.reset('current_password', 'new_password', 'new_password_confirmation'),
    });
}
</script>

<template>
    <AdminLayout title="Mon compte">
        <section class="admin-panel account-profile-panel">
            <div class="admin-panel-heading"><div><h2>Modifier mes identifiants</h2><p>Le mot de passe actuel est requis pour enregistrer les changements.</p></div></div>
            <form class="account-form" @submit.prevent="updateProfile">
                <div class="account-form-grid">
                    <label class="form-field">Nom complet<input v-model="form.name" autocomplete="name" required maxlength="120"><small v-if="form.errors.name">{{ form.errors.name }}</small></label>
                    <label class="form-field">Adresse e-mail<input v-model="form.email" type="email" autocomplete="email" required><small v-if="form.errors.email">{{ form.errors.email }}</small></label>
                    <label class="form-field">Mot de passe actuel<input v-model="form.current_password" type="password" autocomplete="current-password" required><small v-if="form.errors.current_password">{{ form.errors.current_password }}</small></label>
                    <label class="form-field">Nouveau mot de passe (facultatif)<input v-model="form.new_password" type="password" autocomplete="new-password" minlength="12"><small v-if="form.errors.new_password">{{ form.errors.new_password }}</small></label>
                    <label class="form-field">Confirmer le nouveau mot de passe<input v-model="form.new_password_confirmation" type="password" autocomplete="new-password" minlength="12"></label>
                </div>
                <button class="button button-dark" type="submit" :disabled="form.processing">{{ form.processing ? 'Mise à jour…' : 'Enregistrer mes identifiants' }} <AppArrowIcon /></button>
            </form>
        </section>
    </AdminLayout>
</template>
