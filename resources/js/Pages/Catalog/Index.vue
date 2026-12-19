<script setup>
import { onBeforeUnmount, ref, watch } from 'vue';
import axios from 'axios';
import { useForm, usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

const props = defineProps({
    products: { type: Array, required: true },
    categories: { type: Array, required: true },
    facets: { type: Object, required: true },
    filters: { type: Object, required: true },
});

const copy = usePage().props.siteSettings.copy;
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
            <div class="breadcrumb"><a href="/">{{ copy.navigation_home }}</a><span>/</span><span>{{ copy.catalogue_breadcrumb }}</span></div>
            <header class="catalog-heading">
                <div><p class="eyebrow"><span></span>{{ copy.catalogue_eyebrow }}</p><h1>{{ copy.catalogue_title }}</h1></div>
                <p>{{ copy.catalogue_description }}</p>
            </header>

            <form class="catalog-filters" @submit.prevent="applyFilters">
                <div class="catalog-search-wrap"><label class="search-field"><span class="sr-only">{{ copy.catalogue_search_label }}</span><input v-model="form.q" type="search" :placeholder="copy.catalogue_search_label" autocomplete="off" role="combobox" aria-autocomplete="list" :aria-expanded="suggestionsOpen" aria-controls="catalog-suggestions" @focus="suggestionsOpen = suggestions.length > 0" @blur="closeSuggestions" @keydown.esc="suggestionsOpen = false"><button type="submit" :aria-label="copy.catalogue_search_label"><AppArrowIcon direction="up-right" /></button></label><ul v-if="suggestionsOpen && suggestions.length" id="catalog-suggestions" class="catalog-suggestions" role="listbox"><li v-for="item in suggestions" :key="item.slug"><a role="option" :href="`/produits/${item.slug}`"><img :src="item.image" alt=""><span><b>{{ item.name }}</b><small>{{ item.category }}</small></span><strong>{{ money(item.price) }} FCFA</strong></a></li></ul></div>
                <label><span class="sr-only">{{ copy.catalogue_category_label }}</span><select v-model="form.category" @change="applyFilters"><option value="">{{ copy.catalogue_all_categories }}</option><option v-for="category in categories" :key="category.slug" :value="category.slug">{{ category.name }}</option></select></label>
                <label><span class="sr-only">{{ copy.catalogue_usage_label }}</span><select v-model="form.usage" @change="applyFilters"><option value="">{{ copy.catalogue_all_usages }}</option><option v-for="usage in facets.usages" :key="usage" :value="usage">{{ usage }}</option></select></label>
                <label><span class="sr-only">{{ copy.catalogue_color_label }}</span><select v-model="form.color" @change="applyFilters"><option value="">{{ copy.catalogue_all_colors }}</option><option v-for="color in facets.colors" :key="color" :value="color">{{ color }}</option></select></label>
                <label><span class="sr-only">{{ copy.catalogue_size_label }}</span><select v-model="form.size" @change="applyFilters"><option value="">{{ copy.catalogue_all_sizes }}</option><option v-for="size in facets.sizes" :key="size" :value="size">{{ size }}</option></select></label>
                <label><span class="sr-only">{{ copy.catalogue_availability_label }}</span><select v-model="form.available" @change="applyFilters"><option value="">{{ copy.catalogue_all_availability }}</option><option value="1">{{ copy.catalogue_in_stock }}</option><option value="0">{{ copy.catalogue_out_of_stock }}</option></select></label>
                <label class="price-filter"><span class="sr-only">{{ copy.catalogue_min_price }}</span><input v-model="form.min_price" type="number" min="0" :placeholder="copy.catalogue_min_price"></label>
                <label class="price-filter"><span class="sr-only">{{ copy.catalogue_max_price }}</span><input v-model="form.max_price" type="number" min="0" :placeholder="copy.catalogue_max_price"></label>
                <label><span class="sr-only">{{ copy.catalogue_sort_label }}</span><select v-model="form.sort" @change="applyFilters"><option value="recommended">{{ copy.catalogue_sort_recommended }}</option><option value="price-asc">{{ copy.catalogue_sort_price_asc }}</option><option value="price-desc">{{ copy.catalogue_sort_price_desc }}</option><option value="name">{{ copy.catalogue_sort_name }}</option></select></label>
                <button class="catalog-apply-filters" type="submit">{{ copy.catalogue_apply_filters }}</button>
            </form>

            <div class="catalog-result-line"><span>{{ products.length }} {{ products.length > 1 ? copy.catalogue_result_plural : copy.catalogue_result_singular }}</span><span>{{ copy.catalogue_price_currency }}</span></div>

            <div v-if="products.length" class="catalog-grid">
                <a v-for="product in products" :key="product.id" class="catalog-card" :href="`/produits/${product.slug}`">
                    <div class="catalog-card-image"><img :src="product.image" :alt="product.name" loading="lazy"><span class="catalog-category">{{ product.category }}</span><span class="catalog-arrow"><AppArrowIcon direction="up-right" /></span></div>
                    <div class="catalog-card-info"><div><h2>{{ product.name }}</h2><p>{{ product.short_description }}</p></div><strong>{{ money(product.price) }} <small>FCFA</small></strong></div>
                </a>
            </div>

            <div v-else class="catalog-empty"><p class="eyebrow"><span></span>{{ copy.catalogue_empty_eyebrow }}</p><h2>{{ copy.catalogue_empty_title }}</h2><p>{{ copy.catalogue_empty_description }}</p><button class="button button-dark" type="button" @click="form.q = ''; form.category = ''; form.sort = 'recommended'; applyFilters()">{{ copy.catalogue_show_all }} <AppArrowIcon /></button></div>
        </main>
        <StoreFooter />
    </div>
</template>
