<script setup>
import { onBeforeUnmount, ref, watch } from 'vue';
import axios from 'axios';
import { useForm } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

const props = defineProps({
    products: { type: Array, required: true },
    categories: { type: Array, required: true },
    facets: { type: Object, required: true },
    filters: { type: Object, required: true },
});

const form = useForm({ ...props.filters });
const suggestions = ref([]);
const suggestionsOpen = ref(false);
let suggestionTimer;
let suggestionRequest = 0;
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);

function applyFilters() {
    suggestionsOpen.value = false;
    form.get('/boutique', { preserveState: true, replace: true });
}

function closeSuggestions() {
    window.setTimeout(() => { suggestionsOpen.value = false; }, 120);
}

watch(() => form.q, (query) => {
    window.clearTimeout(suggestionTimer);
    const requestId = ++suggestionRequest;
    if ((query ?? '').trim().length < 2) {
        suggestions.value = [];
        suggestionsOpen.value = false;
        return;
    }
    suggestionTimer = window.setTimeout(async () => {
        try {
            const response = await axios.get('/boutique/suggestions', { params: { q: query.trim() } });
            if (requestId === suggestionRequest) {
                suggestions.value = response.data;
                suggestionsOpen.value = true;
            }
        } catch {
            if (requestId === suggestionRequest) suggestions.value = [];
        }
    }, 220);
});

onBeforeUnmount(() => window.clearTimeout(suggestionTimer));
</script>

<template>
    <div id="top" class="site-shell">
        <StoreHeader />
        <StoreFlash />
        <main class="store-page">
            <div class="breadcrumb"><a href="/">Accueil</a><span>/</span><span>Boutique</span></div>
            <header class="catalog-heading">
                <div><p class="eyebrow"><span></span>LE CATALOGUE YACHZ</p><h1>Un espace<br><em>à ton image.</em></h1></div>
                <p>Parcours les bureaux, chaises et accessoires. Filtre les produits selon tes envies.</p>
            </header>

            <form class="catalog-filters" @submit.prevent="applyFilters">
                <div class="catalog-search-wrap"><label class="search-field"><span class="sr-only">Rechercher un produit</span><input v-model="form.q" type="search" placeholder="Rechercher un produit" autocomplete="off" role="combobox" aria-autocomplete="list" :aria-expanded="suggestionsOpen" aria-controls="catalog-suggestions" @focus="suggestionsOpen = suggestions.length > 0" @blur="closeSuggestions" @keydown.esc="suggestionsOpen = false"><button type="submit" aria-label="Lancer la recherche">↗</button></label><ul v-if="suggestionsOpen && suggestions.length" id="catalog-suggestions" class="catalog-suggestions" role="listbox"><li v-for="item in suggestions" :key="item.slug"><a role="option" :href="`/produits/${item.slug}`"><img :src="item.image" alt=""><span><b>{{ item.name }}</b><small>{{ item.category }}</small></span><strong>{{ money(item.price) }} FCFA</strong></a></li></ul></div>
                <label><span class="sr-only">Catégorie</span><select v-model="form.category" @change="applyFilters"><option value="">Toutes les catégories</option><option v-for="category in categories" :key="category.slug" :value="category.slug">{{ category.name }}</option></select></label>
                <label><span class="sr-only">Usage</span><select v-model="form.usage" @change="applyFilters"><option value="">Tous les usages</option><option v-for="usage in facets.usages" :key="usage" :value="usage">{{ usage }}</option></select></label>
                <label><span class="sr-only">Couleur</span><select v-model="form.color" @change="applyFilters"><option value="">Toutes les couleurs</option><option v-for="color in facets.colors" :key="color" :value="color">{{ color }}</option></select></label>
                <label><span class="sr-only">Taille</span><select v-model="form.size" @change="applyFilters"><option value="">Toutes les tailles</option><option v-for="size in facets.sizes" :key="size" :value="size">{{ size }}</option></select></label>
                <label><span class="sr-only">Disponibilité</span><select v-model="form.available" @change="applyFilters"><option value="">Toutes les disponibilités</option><option value="1">En stock</option><option value="0">Épuisés</option></select></label>
                <label class="price-filter"><span class="sr-only">Prix minimum en XOF</span><input v-model="form.min_price" type="number" min="0" placeholder="Prix min."></label>
                <label class="price-filter"><span class="sr-only">Prix maximum en XOF</span><input v-model="form.max_price" type="number" min="0" placeholder="Prix max."></label>
                <label><span class="sr-only">Trier les produits</span><select v-model="form.sort" @change="applyFilters"><option value="recommended">Recommandés</option><option value="price-asc">Prix croissant</option><option value="price-desc">Prix décroissant</option><option value="name">Nom</option></select></label>
                <button class="catalog-apply-filters" type="submit">Appliquer les filtres</button>
            </form>

            <div class="catalog-result-line"><span>{{ products.length }} article{{ products.length > 1 ? 's' : '' }}</span><span>Prix affichés en XOF</span></div>

            <div v-if="products.length" class="catalog-grid">
                <a v-for="product in products" :key="product.id" class="catalog-card" :href="`/produits/${product.slug}`">
                    <div class="catalog-card-image"><img :src="product.image" :alt="product.name" loading="lazy"><span class="catalog-category">{{ product.category }}</span><span class="catalog-arrow" aria-hidden="true">↗</span></div>
                    <div class="catalog-card-info"><div><h2>{{ product.name }}</h2><p>{{ product.short_description }}</p></div><strong>{{ money(product.price) }} <small>FCFA</small></strong></div>
                </a>
            </div>

            <div v-else class="catalog-empty"><p class="eyebrow"><span></span>RIEN À AFFICHER</p><h2>Aucun résultat<br><em>pour le moment.</em></h2><p>Essaie une autre recherche ou affiche toutes les catégories.</p><button class="button button-dark" type="button" @click="form.q = ''; form.category = ''; form.sort = 'recommended'; applyFilters()">Voir tout le catalogue <span>→</span></button></div>
        </main>
        <StoreFooter />
    </div>
</template>
