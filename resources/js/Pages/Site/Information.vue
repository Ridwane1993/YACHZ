<script setup>
import { usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';

defineProps({
    title: { type: String, required: true },
    body: { type: String, required: true },
    eyebrow: { type: String, required: true },
});

const copy = usePage().props.siteSettings.copy;
</script>

<template>
    <div id="top" class="site-shell">
        <StoreHeader />
        <main class="store-page site-information-page">
            <div class="breadcrumb"><a href="/">{{ copy.navigation_home }}</a><span>/</span><span>{{ title }}</span></div>
            <header class="store-page-heading">
                <p class="eyebrow"><span></span>{{ eyebrow }}</p>
                <h1>{{ title }}</h1>
            </header>
            <article class="site-information-content">
                <p>{{ body }}</p>
            </article>
        </main>
        <StoreFooter />
    </div>
</template>

<style scoped>
.site-information-page .store-page-heading {
    margin-top: 52px;
}

.site-information-page .store-page-heading h1 {
    max-width: 900px;
}

.site-information-content {
    max-width: 860px;
    margin: 0 auto 0 0;
    padding-top: 24px;
    border-top: 1px solid var(--line);
}

.site-information-content p {
    margin: 0;
    color: #666;
    font-size: 12px;
    line-height: 2;
    white-space: pre-line;
}

@media (max-width: 640px) {
    .site-information-page .store-page-heading {
        margin: 45px 0 28px;
    }

    .site-information-content p {
        font-size: 11px;
    }
}
</style>
