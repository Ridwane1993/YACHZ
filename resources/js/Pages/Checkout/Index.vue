<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';

const props = defineProps({
    items: { type: Array, required: true },
    subtotal: { type: Number, required: true },
    cities: { type: Array, required: true },
    bundleDiscount: { type: Object, required: true },
});

const otherCityOption = 'Autre ville / commune';
const form = useForm({ customer_name: '', customer_email: '', phone: '', city: '', other_city: '', district: '', landmark: '', payment_method: 'cod', cod_payment_type: 'cash', terms: false });
const isOutsideCoverage = computed(() => form.city === otherCityOption);
const total = computed(() => props.subtotal - props.bundleDiscount.amount);
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);

watch(() => form.city, () => { form.district = ''; form.other_city = ''; });

function submit() {
    form.post('/commande');
}
</script>

<template>
    <div id="top" class="site-shell">
        <StoreHeader />
        <main class="store-page checkout-page">
            <div class="breadcrumb"><a href="/">Accueil</a><span>/</span><a href="/panier">Panier</a><span>/</span><span>Livraison et paiement</span></div>
            <header class="store-page-heading"><p class="eyebrow"><span></span>DERNIÈRE ÉTAPE</p><h1>Où te livrer<span> ?</span></h1><p>Renseigne tes coordonnées et ton quartier. L’équipe confirmera la commande avant sa préparation.</p></header>

            <form class="checkout-layout" @submit.prevent="submit">
                <div class="checkout-form-column">
                    <section class="checkout-block"><div class="checkout-block-heading"><span>01</span><div><h2>Coordonnées</h2><p>Le téléphone sert à te joindre pour confirmer la livraison.</p></div></div>
                        <div class="form-grid"><label class="form-field form-field-wide">Nom complet<input v-model="form.customer_name" autocomplete="name" required><small v-if="form.errors.customer_name">{{ form.errors.customer_name }}</small></label><label class="form-field form-field-wide">Adresse e-mail<input v-model="form.customer_email" type="email" autocomplete="email" required><small v-if="form.errors.customer_email">{{ form.errors.customer_email }}</small></label><label class="form-field form-field-wide">Numéro de téléphone<input v-model="form.phone" type="tel" autocomplete="tel" required placeholder="Ex. +229 01 23 45 67 89"><small>Utilisé par l’équipe et le livreur pour te joindre au sujet de la commande.</small><small v-if="form.errors.phone">{{ form.errors.phone }}</small></label></div>
                    </section>

                    <section class="checkout-block"><div class="checkout-block-heading"><span>02</span><div><h2>Adresse de livraison</h2><p>La livraison est gratuite à Cotonou, Abomey-Calavi et Porto-Novo.</p></div></div>
                        <div class="form-grid"><label class="form-field">Ville<select v-model="form.city" required><option disabled value="">Choisir une ville</option><option v-for="city in cities" :key="city" :value="city">{{ city }}</option><option :value="otherCityOption">Autre ville / commune</option></select><small v-if="form.errors.city">{{ form.errors.city }}</small></label><label v-if="isOutsideCoverage" class="form-field">Précise ta ville ou commune<input v-model="form.other_city" required maxlength="120" autocomplete="address-level2"><small v-if="form.errors.other_city">{{ form.errors.other_city }}</small></label><label class="form-field">Quartier<input v-model="form.district" autocomplete="address-level3" required maxlength="120"><small v-if="form.errors.district">{{ form.errors.district }}</small></label><label class="form-field form-field-wide">Repère pour le livreur<input v-model="form.landmark" placeholder="Ex. près d’un lieu connu dans le quartier"><small v-if="form.errors.landmark">{{ form.errors.landmark }}</small></label></div>
                        <p v-if="form.city && isOutsideCoverage" class="zone-selected">Hors de ces trois villes, YACHZ confirmera la possibilité de livraison et ses frais avant de valider la commande. Le total final sera communiqué avant confirmation.</p>
                        <p v-else-if="form.city" class="zone-selected">La livraison est gratuite dans cette ville.</p>
                    </section>

                    <section class="checkout-block"><div class="checkout-block-heading"><span>03</span><div><h2>Paiement à la livraison</h2><p>Tu règleras le montant total de ta commande directement au livreur, au moment de la remise.</p></div></div>
                        <label class="payment-choice" :class="{ selected: form.cod_payment_type === 'cash' }"><input v-model="form.cod_payment_type" type="radio" value="cash"><span><b>Espèces</b><small>Montant à remettre au livreur à la réception.</small></span><i>{{ form.cod_payment_type === 'cash' ? '✓' : '○' }}</i></label>
                        <label class="payment-choice" :class="{ selected: form.cod_payment_type === 'mobile_money' }"><input v-model="form.cod_payment_type" type="radio" value="mobile_money"><span><b>Mobile Money</b><small>Tu paieras le livreur au moment de la livraison.</small></span><i>{{ form.cod_payment_type === 'mobile_money' ? '✓' : '○' }}</i></label>
                        <p v-if="form.errors.cod_payment_type" class="field-error">{{ form.errors.cod_payment_type }}</p>
                    </section>
                </div>

                <aside class="checkout-summary"><p class="eyebrow"><span></span>TA COMMANDE</p><div v-for="item in items" :key="item.id" class="checkout-line"><span>{{ item.quantity }} × {{ item.name }}<small v-if="item.options?.color || item.options?.size">{{ [item.options.color, item.options.size].filter(Boolean).join(' · ') }}</small><small v-if="item.assembly">Montage à domicile</small></span><b>{{ money(item.line_total) }} FCFA</b></div><div class="checkout-line"><span>Sous-total</span><b>{{ money(subtotal) }} FCFA</b></div><div v-if="bundleDiscount.amount" class="checkout-line"><span>Remise · {{ bundleDiscount.name }}</span><b>− {{ money(bundleDiscount.amount) }} FCFA</b></div><div class="checkout-line"><span>Livraison</span><b>{{ !form.city ? 'À préciser' : isOutsideCoverage ? 'À confirmer' : 'Gratuite' }}</b></div><div class="checkout-grand-total"><span>{{ isOutsideCoverage || !form.city ? 'Total provisoire' : 'Total' }}</span><strong>{{ money(total) }} FCFA</strong></div>
                    <label class="terms-choice"><input v-model="form.terms" type="checkbox"><span>Je confirme que mes coordonnées et mon adresse sont correctes.</span></label><small v-if="form.errors.terms" class="field-error">{{ form.errors.terms }}</small>
                    <button class="button button-dark checkout-submit" type="submit" :disabled="form.processing">{{ form.processing ? 'Enregistrement…' : 'Enregistrer la commande' }} <span>→</span></button>
                    <p class="checkout-disclaimer">L’équipe YACHZ te contactera pour confirmer ta commande avant sa préparation.</p>
                </aside>
            </form>
        </main>
        <StoreFooter />
    </div>
</template>
