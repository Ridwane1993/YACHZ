<script setup>
import { ref } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

const props = defineProps({ product: { type: Object, required: true }, related: { type: Array, required: true }, reviews: { type: Array, required: true } });
const copy = usePage().props.siteSettings.copy;
const selectedImage = ref(props.product.gallery[0]);
const form = useForm({ product_id: props.product.id, quantity: 1, color: props.product.options.colors?.[0] ?? '', size: props.product.options.sizes?.[0] ?? '', assembly: false });
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);

function addToCart() {
    form.post('/panier/articles');
}
</script>

<template>
    <div id="top" class="site-shell">
        <StoreHeader />
        <StoreFlash />
        <main class="store-page product-page">
            <div class="breadcrumb"><a href="/">{{ copy.navigation_home }}</a><span>/</span><a href="/boutique">{{ copy.produit_breadcrumb }}</a><span>/</span><span>{{ product.name }}</span></div>
            <div class="product-detail-grid">
                <div class="product-gallery">
                    <div class="product-main-image"><img :src="selectedImage" :alt="product.name"></div>
                    <div class="product-thumbnails"><button v-for="image in product.gallery" :key="image" type="button" :class="{ selected: image === selectedImage }" :aria-label="`${copy.produit_thumbnail_label} ${product.name}`" @click="selectedImage = image"><img :src="image" alt=""></button></div>
                </div>
                <section class="product-detail-copy">
                    <p class="eyebrow"><span></span>{{ product.category }}</p>
                    <h1>{{ product.name }}</h1>
                    <p class="product-short">{{ product.short_description }}</p>
                    <div class="product-price">{{ money(product.price) }} <small>FCFA</small></div>
                    <p class="stock-label" :class="{ 'out-of-stock': product.stock < 1 }"><span></span>{{ product.stock > 0 ? copy.produit_in_stock : copy.produit_unavailable }}</p>

                    <div class="product-options"><div v-if="product.options.colors?.length" class="option-block"><label for="color-choice">{{ copy.produit_color_label }}</label><select id="color-choice" v-model="form.color"><option v-for="color in product.options.colors" :key="color" :value="color">{{ color }}</option></select></div><div v-if="product.options.sizes?.length" class="option-block"><label for="size-choice">{{ copy.produit_size_label }}</label><select id="size-choice" v-model="form.size"><option v-for="size in product.options.sizes" :key="size" :value="size">{{ size }}</option></select></div></div>
                    <label v-if="product.assembly_available" class="assembly-choice"><input v-model="form.assembly" type="checkbox"><span><b>{{ copy.produit_assembly_label }}</b><small>{{ copy.produit_assembly_price.replace('{price}', money(product.assembly_price)) }}</small></span></label>
                    <div class="purchase-row"><label for="quantity">{{ copy.produit_quantity_label }}</label><input id="quantity" v-model.number="form.quantity" type="number" min="1" :max="Math.max(1, Math.min(product.stock, 10))"><button class="button button-dark" type="button" :disabled="product.stock < 1 || form.processing" @click="addToCart">{{ copy.produit_add_to_cart }} <AppArrowIcon /></button></div>
                    <p v-if="form.errors.quantity" class="field-error">{{ form.errors.quantity }}</p>
                    <ul v-if="product.highlights?.length" class="product-highlights"><li v-for="(highlight, index) in product.highlights" :key="index">{{ highlight }}</li></ul>
                    <dl v-if="product.dimensions || product.box_contents" class="product-specifications"><template v-if="product.dimensions"><dt>{{ copy.produit_dimensions_label }}</dt><dd>{{ product.dimensions }}</dd></template><template v-if="product.box_contents"><dt>{{ copy.produit_box_contents_label }}</dt><dd>{{ product.box_contents }}</dd></template></dl>
                    <div class="product-info-list"><details open><summary>{{ copy.produit_description_label }} <span>+</span></summary><p>{{ product.description }}</p></details><details><summary>{{ copy.produit_delivery_label }} <span>+</span></summary><p>{{ copy.produit_delivery_description }}</p></details><details><summary>{{ copy.produit_warranty_label }} <span>+</span></summary><p>{{ copy.produit_warranty_paragraph_1 }}</p><p>{{ copy.produit_warranty_paragraph_2 }}</p><p>{{ copy.produit_warranty_paragraph_3 }}</p><p>{{ copy.produit_warranty_paragraph_4 }}</p><p>{{ copy.produit_warranty_paragraph_5 }}</p></details></div>
                    <a v-if="product.assembly_video_url" class="product-assembly-video" :href="product.assembly_video_url" target="_blank" rel="noopener noreferrer">{{ copy.produit_assembly_video }} <AppArrowIcon direction="up-right" /></a>
                </section>
            </div>

            <section class="product-reviews">
                <div class="section-heading"><div><p class="eyebrow"><span></span>{{ copy.produit_reviews_eyebrow }}</p><h2>{{ copy.produit_reviews_title }}</h2></div><a class="text-link" :href="`/avis-support?product_id=${product.id}`">{{ copy.produit_write_review }} <AppArrowIcon /></a></div>
                <div v-if="reviews.length" class="product-review-grid"><article v-for="(review, index) in reviews" :key="index"><p class="review-stars">{{ '★'.repeat(review.rating) }}</p><p>{{ review.message }}</p><div v-if="review.media?.length" class="product-review-media"><template v-for="(attachment, mediaIndex) in review.media" :key="mediaIndex"><a v-if="attachment.type === 'image'" :href="attachment.url" target="_blank" rel="noopener noreferrer"><img :src="attachment.url" :alt="`Photo de l’avis de ${review.name}`" loading="lazy"></a><video v-else controls playsinline preload="metadata"><source :src="attachment.url" :type="attachment.mime_type">La lecture de cette vidéo n’est pas prise en charge.</video></template></div><small>{{ review.name }} · {{ review.date }}</small></article></div>
                <p v-else class="product-review-empty">{{ copy.produit_no_reviews }}</p>
            </section>

            <section v-if="related.length" class="related-products"><div class="section-heading"><div><p class="eyebrow"><span></span>{{ copy.produit_related_eyebrow }}</p><h2>{{ copy.produit_related_title }}</h2></div></div><div class="catalog-grid related-grid"><a v-for="item in related" :key="item.id" class="catalog-card" :href="`/produits/${item.slug}`"><div class="catalog-card-image"><img :src="item.image" :alt="item.name" loading="lazy"></div><div class="catalog-card-info"><div><h2>{{ item.name }}</h2><p>{{ item.category }}</p></div><strong>{{ money(item.price) }} <small>FCFA</small></strong></div></a></div></section>
        </main>
        <StoreFooter />
    </div>
</template>
