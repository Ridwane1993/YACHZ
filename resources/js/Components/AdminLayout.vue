<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import StoreFlash from './StoreFlash.vue';

defineProps({ title: { type: String, required: true } });
const page = usePage();
</script>

<template>
    <div class="admin-shell">
        <aside class="admin-sidebar"><a class="wordmark" href="/admin">YACHZ<span>®</span></a><p class="admin-kicker">ESPACE ADMIN</p><nav><Link href="/admin">Vue d’ensemble</Link><Link href="/admin/produits">Produits et stocks</Link><Link href="/admin/setups">Setups et packs</Link><Link href="/admin/commandes">Commandes</Link><Link href="/admin/clients">Clients</Link><Link href="/admin/livraisons">Livraisons</Link><Link href="/admin/demandes">Demandes de devis</Link><Link href="/admin/avis-support">Avis et SAV</Link><Link href="/admin/contenus">Contenus du site</Link><Link href="/admin/profil">Mon compte</Link><Link v-if="page.props.auth?.user?.is_super_admin" href="/admin/comptes">Comptes et accès</Link></nav><button class="admin-logout" type="button" @click="router.post('/admin/logout')">Déconnexion</button></aside>
        <main class="admin-main"><StoreFlash /><header class="admin-topbar"><div><p class="eyebrow"><span></span>YACHZ · ADMINISTRATION</p><h1>{{ title }}</h1></div><span class="admin-user">{{ page.props.auth?.user?.name ?? 'Administration' }}</span></header><slot /></main>
    </div>
</template>
