<script setup>
import { router, useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Components/AdminLayout.vue';

const props = defineProps({
    admins: { type: Array, required: true },
    pendingUsers: { type: Array, required: true },
    currentUserId: { type: Number, required: true },
});

const createForm = useForm({ name: '', email: '', password: '', password_confirmation: '' });

function createAccount() {
    createForm.post('/admin/comptes', {
        preserveScroll: true,
        onSuccess: () => createForm.reset(),
    });
}

function updateAccess(user, isAdmin) {
    useForm({ is_admin: isAdmin }).patch(`/admin/comptes/${user.id}/acces`, { preserveScroll: true });
}

function deleteAccount(user) {
    if (window.confirm(`Supprimer définitivement le compte de ${user.name} (${user.email}) ?`)) {
        router.delete(`/admin/comptes/${user.id}`, { preserveScroll: true });
    }
}

</script>

<template>
    <AdminLayout title="Comptes et accès">
        <section class="admin-panel">
            <div class="admin-panel-heading"><div><h2>Créer un compte d’équipe</h2><p>Le compte sera en attente jusqu’à ce que tu valides son accès administrateur.</p></div></div>
            <form class="account-form" @submit.prevent="createAccount">
                <div class="account-form-grid">
                    <label class="form-field">Nom complet<input v-model="createForm.name" autocomplete="name" required maxlength="120"><small v-if="createForm.errors.name">{{ createForm.errors.name }}</small></label>
                    <label class="form-field">Adresse e-mail<input v-model="createForm.email" type="email" autocomplete="email" required><small v-if="createForm.errors.email">{{ createForm.errors.email }}</small></label>
                    <label class="form-field">Mot de passe provisoire<input v-model="createForm.password" type="password" autocomplete="new-password" minlength="12" required><small v-if="createForm.errors.password">{{ createForm.errors.password }}</small></label>
                    <label class="form-field">Confirmer le mot de passe<input v-model="createForm.password_confirmation" type="password" autocomplete="new-password" minlength="12" required></label>
                </div>
                <button class="button button-dark" type="submit" :disabled="createForm.processing">{{ createForm.processing ? 'Création…' : 'Créer le compte en attente' }} <AppArrowIcon /></button>
            </form>
        </section>

        <section class="admin-panel">
            <div class="admin-panel-heading"><div><h2>Demandes en attente</h2><p>Valide un compte pour lui donner accès aux mêmes commandes, produits et demandes que toi.</p></div></div>
            <div class="admin-table-wrap"><table><thead><tr><th>Nom</th><th>Adresse e-mail</th><th>Créé le</th><th>Accès</th><th>Compte</th></tr></thead><tbody>
                <tr v-for="user in pendingUsers" :key="user.id"><td>{{ user.name }}</td><td>{{ user.email }}</td><td>{{ new Date(user.created_at).toLocaleDateString('fr-FR') }}</td><td><button class="button button-dark account-action" type="button" @click="updateAccess(user, true)">Valider l’accès</button></td><td><button class="admin-text-button account-revoke" type="button" @click="deleteAccount(user)">Supprimer</button></td></tr>
                <tr v-if="!pendingUsers.length"><td colspan="5">Aucun compte en attente.</td></tr>
            </tbody></table></div>
        </section>

        <section class="admin-panel">
            <div class="admin-panel-heading"><div><h2>Administrateurs actifs</h2><p>Tous ces comptes disposent des mêmes droits d’administration.</p></div></div>
            <div class="admin-table-wrap"><table><thead><tr><th>Nom</th><th>Adresse e-mail</th><th>Créé le</th><th>Accès</th><th>Compte</th></tr></thead><tbody>
                <tr v-for="user in admins" :key="user.id"><td>{{ user.name }}<small v-if="user.id === currentUserId">Ton compte</small></td><td>{{ user.email }}</td><td>{{ new Date(user.created_at).toLocaleDateString('fr-FR') }}</td><td><button v-if="user.id !== currentUserId" class="admin-text-button account-revoke" type="button" @click="updateAccess(user, false)">Retirer l’accès</button><span v-else class="account-self-label">Compte actuel</span></td><td><button v-if="user.id !== currentUserId" class="admin-text-button account-revoke" type="button" @click="deleteAccount(user)">Supprimer</button><span v-else class="account-self-label">—</span></td></tr>
            </tbody></table></div>
        </section>

    </AdminLayout>
</template>
