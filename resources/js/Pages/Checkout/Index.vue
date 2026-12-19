<script setup>
import { computed, watch } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';

const props = defineProps({
    items: { type: Array, required: true },
    subtotal: { type: Number, required: true },
    cities: { type: Array, required: true },
    bundleDiscount: { type: Object, required: true },
});

const copy = usePage().props.siteSettings.copy;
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
            <div class="breadcrumb"><a href="/">{{ copy.navigation_home }}</a><span>/</span><a href="/panier">{{ copy.panier_breadcrumb }}</a><span>/</span><span>{{ copy.commande_breadcrumb }}</span></div>
            <header class="store-page-heading"><p class="eyebrow"><span></span>{{ copy.commande_eyebrow }}</p><h1>{{ copy.commande_title }}</h1><p>{{ copy.commande_description }}</p></header>

            <form class="checkout-layout" @submit.prevent="submit">
                <div class="checkout-form-column">
                    <section class="checkout-block"><div class="checkout-block-heading"><span>01</span><div><h2>{{ copy.commande_contact_title }}</h2><p>{{ copy.commande_contact_description }}</p></div></div>
                        <div class="form-grid"><label class="form-field form-field-wide">{{ copy.commande_name_label }}<input v-model="form.customer_name" autocomplete="name" required><small v-if="form.errors.customer_name">{{ form.errors.customer_name }}</small></label><label class="form-field form-field-wide">{{ copy.commande_email_label }}<input v-model="form.customer_email" type="email" autocomplete="email" required><small v-if="form.errors.customer_email">{{ form.errors.customer_email }}</small></label><label class="form-field form-field-wide">{{ copy.commande_phone_label }}<input v-model="form.phone" type="tel" autocomplete="tel" required :placeholder="copy.commande_phone_placeholder"><small>{{ copy.commande_phone_hint }}</small><small v-if="form.errors.phone">{{ form.errors.phone }}</small></label></div>
                    </section>

                    <section class="checkout-block"><div class="checkout-block-heading"><span>02</span><div><h2>{{ copy.commande_address_title }}</h2><p>{{ copy.commande_address_description }}</p></div></div>
                        <div class="form-grid"><label class="form-field">{{ copy.commande_city_label }}<select v-model="form.city" required><option disabled value="">{{ copy.commande_city_placeholder }}</option><option v-for="city in cities" :key="city" :value="city">{{ city }}</option><option :value="otherCityOption">{{ copy.commande_other_city }}</option></select><small v-if="form.errors.city">{{ form.errors.city }}</small></label><label v-if="isOutsideCoverage" class="form-field">{{ copy.commande_other_city_label }}<input v-model="form.other_city" required maxlength="120" autocomplete="address-level2"><small v-if="form.errors.other_city">{{ form.errors.other_city }}</small></label><label class="form-field">{{ copy.commande_district_label }}<input v-model="form.district" autocomplete="address-level3" required maxlength="120"><small v-if="form.errors.district">{{ form.errors.district }}</small></label><label class="form-field form-field-wide">{{ copy.commande_landmark_label }}<input v-model="form.landmark" :placeholder="copy.commande_landmark_placeholder"><small v-if="form.errors.landmark">{{ form.errors.landmark }}</small></label></div>
                        <p v-if="form.city && isOutsideCoverage" class="zone-selected">{{ copy.commande_outside_zone }}</p>
                        <p v-else-if="form.city" class="zone-selected">{{ copy.commande_free_delivery_city }}</p>
                    </section>

                    <section class="checkout-block"><div class="checkout-block-heading"><span>03</span><div><h2>{{ copy.commande_payment_title }}</h2><p>{{ copy.commande_payment_description }}</p></div></div>
                        <label class="payment-choice" :class="{ selected: form.cod_payment_type === 'cash' }"><input v-model="form.cod_payment_type" type="radio" value="cash"><span><b>{{ copy.commande_cash }}</b><small>{{ copy.commande_cash_description }}</small></span><i>{{ form.cod_payment_type === 'cash' ? '✓' : '○' }}</i></label>
                        <label class="payment-choice" :class="{ selected: form.cod_payment_type === 'mobile_money' }"><input v-model="form.cod_payment_type" type="radio" value="mobile_money"><span><b>{{ copy.commande_mobile_money }}</b><small>{{ copy.commande_mobile_description }}</small></span><i>{{ form.cod_payment_type === 'mobile_money' ? '✓' : '○' }}</i></label>
                        <p v-if="form.errors.cod_payment_type" class="field-error">{{ form.errors.cod_payment_type }}</p>
                    </section>
                </div>

                <aside class="checkout-summary"><p class="eyebrow"><span></span>{{ copy.commande_summary }}</p><div v-for="item in items" :key="item.id" class="checkout-line"><span>{{ item.quantity }} × {{ item.name }}<small v-if="item.options?.color || item.options?.size">{{ [item.options.color, item.options.size].filter(Boolean).join(' · ') }}</small><small v-if="item.assembly">{{ copy.panier_assembly }}</small></span><b>{{ money(item.line_total) }} FCFA</b></div><div class="checkout-line"><span>{{ copy.commande_subtotal }}</span><b>{{ money(subtotal) }} FCFA</b></div><div v-if="bundleDiscount.amount" class="checkout-line"><span>{{ copy.commande_discount_label }} · {{ bundleDiscount.name }}</span><b>− {{ money(bundleDiscount.amount) }} FCFA</b></div><div class="checkout-line"><span>{{ copy.commande_delivery }}</span><b>{{ !form.city ? copy.commande_delivery_to_define : isOutsideCoverage ? copy.commande_delivery_to_confirm : copy.commande_free }}</b></div><div class="checkout-grand-total"><span>{{ isOutsideCoverage || !form.city ? copy.commande_provisional_total : copy.commande_total }}</span><strong>{{ money(total) }} FCFA</strong></div>
                    <label class="terms-choice"><input v-model="form.terms" type="checkbox"><span>{{ copy.commande_terms }}</span></label><small v-if="form.errors.terms" class="field-error">{{ form.errors.terms }}</small>
                    <button class="button button-dark checkout-submit" type="submit" :disabled="form.processing">{{ form.processing ? copy.commande_processing : copy.commande_save }} <AppArrowIcon /></button>
                    <p class="checkout-disclaimer">{{ copy.commande_disclaimer }}</p>
                </aside>
            </form>
        </main>
        <StoreFooter />
    </div>
</template>
