<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';
import StoreFlash from '../../Components/StoreFlash.vue';

const props = defineProps({ product: { type: Object, required: true }, related: { type: Array, required: true }, reviews: { type: Array, required: true } });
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
            <div class="breadcrumb"><a href="/">Accueil</a><span>/</span><a href="/boutique">Boutique</a><span>/</span><span>{{ product.name }}</span></div>
            <div class="product-detail-grid">
                <div class="product-gallery">
                    <div class="product-main-image"><img :src="selectedImage" :alt="product.name"></div>
                    <div class="product-thumbnails"><button v-for="image in product.gallery" :key="image" type="button" :class="{ selected: image === selectedImage }" :aria-label="`Voir une autre photo de ${product.name}`" @click="selectedImage = image"><img :src="image" alt=""></button></div>
                </div>
                <section class="product-detail-copy">
                    <p class="eyebrow"><span></span>{{ product.category }}</p>
                    <h1>{{ product.name }}</h1>
                    <p class="product-short">{{ product.short_description }}</p>
                    <div class="product-price">{{ money(product.price) }} <small>FCFA</small></div>
                    <p class="stock-label" :class="{ 'out-of-stock': product.stock < 1 }"><span></span>{{ product.stock > 0 ? 'En stock' : 'Indisponible' }}</p>

                    <div class="product-options"><div v-if="product.options.colors?.length" class="option-block"><label for="color-choice">Couleur</label><select id="color-choice" v-model="form.color"><option v-for="color in product.options.colors" :key="color" :value="color">{{ color }}</option></select></div><div v-if="product.options.sizes?.length" class="option-block"><label for="size-choice">Taille</label><select id="size-choice" v-model="form.size"><option v-for="size in product.options.sizes" :key="size" :value="size">{{ size }}</option></select></div></div>
                    <label v-if="product.assembly_available" class="assembly-choice"><input v-model="form.assembly" type="checkbox"><span><b>Montage à domicile</b><small>Ajout de {{ money(product.assembly_price) }} FCFA par produit.</small></span></label>
                    <div class="purchase-row"><label for="quantity">Quantité</label><input id="quantity" v-model.number="form.quantity" type="number" min="1" :max="Math.max(1, Math.min(product.stock, 10))"><button class="button button-dark" type="button" :disabled="product.stock < 1 || form.processing" @click="addToCart">Ajouter au panier <span aria-hidden="true">→</span></button></div>
                    <p v-if="form.errors.quantity" class="field-error">{{ form.errors.quantity }}</p>
                    <ul v-if="product.highlights?.length" class="product-highlights"><li v-for="(highlight, index) in product.highlights" :key="index">{{ highlight }}</li></ul>
                    <dl v-if="product.dimensions || product.box_contents" class="product-specifications"><template v-if="product.dimensions"><dt>Dimensions</dt><dd>{{ product.dimensions }}</dd></template><template v-if="product.box_contents"><dt>Contenu du carton</dt><dd>{{ product.box_contents }}</dd></template></dl>
                    <div class="product-info-list"><details open><summary>Description <span>+</span></summary><p>{{ product.description }}</p></details><details><summary>Livraison et paiement <span>+</span></summary><p>La livraison est gratuite à Cotonou, Abomey-Calavi et Porto-Novo. Pour une autre ville, YACHZ confirmera la possibilité de livraison et les frais avant de valider la commande. Le paiement se fait à la livraison : le livreur encaisse le montant convenu en espèces ou par Mobile Money.</p></details><details><summary>Garantie et retours <span>+</span></summary><p>Chaque produit est vérifié par l’équipe YACHZ avant de quitter notre stock.</p><p><strong>Livraison avec installation :</strong> dans la plupart des cas, on livre et on installe nous-mêmes chez toi. On vérifie ensemble que tout est en ordre avant de partir.</p><p><strong>Livraison sans installation :</strong> ouvre et vérifie ton colis devant le livreur, avant qu’il reparte. Si quelque chose ne va pas, on le règle sur place.</p><p><strong>Garantie 3 mois :</strong> si un défaut de fabrication apparaît après la livraison, écris-nous sur WhatsApp. On répare ou on remplace la pièce.</p><p>La garantie ne couvre pas les dégâts causés par une mauvaise utilisation, un choc ou une modification du produit.</p></details></div>
                    <a v-if="product.assembly_video_url" class="product-assembly-video" :href="product.assembly_video_url" target="_blank" rel="noopener noreferrer">Voir la vidéo de montage <span aria-hidden="true">↗</span></a>
                </section>
            </div>

            <section class="product-reviews">
                <div class="section-heading"><div><p class="eyebrow"><span></span>AVIS CLIENTS</p><h2>Leur expérience.</h2></div><a class="text-link" :href="`/avis-support?product_id=${product.id}`">Donner mon avis <span>→</span></a></div>
                <div v-if="reviews.length" class="product-review-grid"><article v-for="(review, index) in reviews" :key="index"><p class="review-stars">{{ '★'.repeat(review.rating) }}</p><p>{{ review.message }}</p><small>{{ review.name }} · {{ review.date }}</small></article></div>
                <p v-else class="product-review-empty">Aucun avis publié pour le moment.</p>
            </section>

            <section v-if="related.length" class="related-products"><div class="section-heading"><div><p class="eyebrow"><span></span>À DÉCOUVRIR</p><h2>Dans la même<br><em>collection.</em></h2></div></div><div class="catalog-grid related-grid"><a v-for="item in related" :key="item.id" class="catalog-card" :href="`/produits/${item.slug}`"><div class="catalog-card-image"><img :src="item.image" :alt="item.name" loading="lazy"></div><div class="catalog-card-info"><div><h2>{{ item.name }}</h2><p>{{ item.category }}</p></div><strong>{{ money(item.price) }} <small>FCFA</small></strong></div></a></div></section>
        </main>
        <StoreFooter />
    </div>
</template>
