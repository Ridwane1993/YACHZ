<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({ email: '', password: '', remember: true });
function submit() { form.post('/admin/login'); }
</script>

<template>
    <main class="admin-login"><a class="wordmark" href="/">YACHZ<span>®</span></a><form class="admin-login-card" @submit.prevent="submit"><p class="eyebrow"><span></span>ESPACE ÉQUIPE</p><h1>Connexion admin</h1><label class="form-field">Adresse e-mail<input v-model="form.email" type="email" autocomplete="username" required><small v-if="form.errors.email">{{ form.errors.email }}</small></label><label class="form-field">Mot de passe<input v-model="form.password" type="password" autocomplete="current-password" required><small v-if="form.errors.password">{{ form.errors.password }}</small></label><button class="button button-dark" type="submit" :disabled="form.processing">Se connecter <AppArrowIcon /></button><p>Accès réservé à l’équipe YACHZ.</p></form></main>
</template>
