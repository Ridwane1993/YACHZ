<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';

const props = defineProps({ order: { type: Object, required: true }, token: { type: String, required: true } });
const page = usePage();
const copy = page.props.siteSettings.copy;
const form = useForm({ proof: null, confirmation: false, payment_received: false });
const active = props.order.status === 'out_for_delivery';

function chooseProof(event) {
    form.proof = event.target.files?.[0] ?? null;
}

function submit() {
    form.post(`/course/${props.token}/livree`, { forceFormData: true });
}
</script>

<template>
    <div id="top" class="site-shell">
        <StoreHeader />
        <main class="store-page courier-page">
            <div class="breadcrumb"><a href="/">{{ copy.navigation_home }}</a><span>/</span><span>{{ copy.livreur_breadcrumb }}</span></div>
            <header class="store-page-heading"><p class="eyebrow"><span></span>{{ copy.livreur_eyebrow }}</p><h1>{{ copy.livreur_title }} <span>{{ order.number }}</span></h1><p>{{ copy.livreur_description }}</p></header>
            <p v-if="page.props.flash?.success" class="tracking-result">{{ page.props.flash.success }}</p>
            <section class="courier-order-card">
                <div class="admin-panel-heading"><div><p class="eyebrow"><span></span>{{ copy.livreur_status_label }}</p><h2>{{ order.status === 'delivered' ? copy.livreur_status_delivered : order.status === 'out_for_delivery' ? copy.livreur_status_out_for_delivery : copy.livreur_status_preparing }}</h2></div></div>
                <h2>{{ copy.livreur_customer }}</h2>
                <p><strong>{{ order.customer_name }}</strong></p>
                <p><a :href="`tel:${order.phone}`">{{ copy.livreur_phone }} : {{ order.phone }}</a></p>
                <p><a :href="`https://wa.me/${order.whatsapp_phone.replace(/\D/g, '')}`" target="_blank" rel="noopener">{{ copy.livreur_whatsapp }}</a></p>
                <h2>{{ copy.livreur_address }}</h2>
                <p>{{ order.district }}, {{ order.city }}</p>
                <p v-if="order.landmark">{{ copy.livreur_landmark }} : {{ order.landmark }}</p>
                <h2>{{ copy.livreur_items }}</h2>
                <ul><li v-for="(item, index) in order.items" :key="index">{{ item.quantity }} × {{ item.name }}<small v-if="item.variant"> · {{ item.variant }}</small></li></ul>
                <div class="courier-collection-due"><b>{{ copy.livreur_to_collect }} : {{ new Intl.NumberFormat('fr-FR').format(order.total) }} XOF</b><span>{{ copy.livreur_payment_method }} : {{ order.cod_payment_type === 'mobile_money' ? copy.commande_mobile_money : copy.livreur_cash }}</span></div>
                <p v-if="order.status === 'delivered'" class="courier-delivered-note">{{ copy.livreur_delivered_note.replace('{date}', order.delivered_at) }}</p>
                <form v-else-if="active" class="courier-proof-form" @submit.prevent="submit">
                    <h2>{{ copy.livreur_confirm_delivery }}</h2>
                    <label class="terms-choice"><input v-model="form.payment_received" type="checkbox" required><span>{{ copy.livreur_payment_received.replace('{amount}', new Intl.NumberFormat('fr-FR').format(order.total)) }}</span></label>
                    <small v-if="form.errors.payment_received" class="field-error">{{ form.errors.payment_received }}</small>
                    <label class="form-field">{{ copy.livreur_proof_label }}<input type="file" accept="image/jpeg,image/png,image/webp" required @change="chooseProof"><small v-if="form.errors.proof">{{ form.errors.proof }}</small></label>
                    <label class="terms-choice"><input v-model="form.confirmation" type="checkbox" required><span>{{ copy.livreur_confirmation }}</span></label>
                    <small v-if="form.errors.confirmation" class="field-error">{{ form.errors.confirmation }}</small>
                    <button class="button button-dark" type="submit" :disabled="form.processing || !form.proof">{{ form.processing ? copy.livreur_processing : copy.livreur_submit }} <AppArrowIcon /></button>
                </form>
                <p v-else class="courier-delivered-note">{{ copy.livreur_not_active }}</p>
            </section>
        </main>
        <StoreFooter />
    </div>
</template>
