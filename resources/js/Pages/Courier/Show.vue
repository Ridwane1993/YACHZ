<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import StoreFooter from '../../Components/StoreFooter.vue';
import StoreHeader from '../../Components/StoreHeader.vue';

const props = defineProps({ order: { type: Object, required: true }, token: { type: String, required: true } });
const page = usePage();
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
            <div class="breadcrumb"><a href="/">Accueil</a><span>/</span><span>Espace livreur</span></div>
            <header class="store-page-heading"><p class="eyebrow"><span></span>ESPACE LIVREUR</p><h1>Course <span>{{ order.number }}</span></h1><p>Consulte les informations utiles à cette livraison.</p></header>
            <p v-if="page.props.flash?.success" class="tracking-result">{{ page.props.flash.success }}</p>
            <section class="courier-order-card">
                <div class="admin-panel-heading"><div><p class="eyebrow"><span></span>STATUT</p><h2>{{ order.status === 'delivered' ? 'Livrée' : order.status === 'out_for_delivery' ? 'En cours de livraison' : 'En préparation' }}</h2></div></div>
                <h2>Client</h2>
                <p><strong>{{ order.customer_name }}</strong></p>
                <p><a :href="`tel:${order.phone}`">Téléphone : {{ order.phone }}</a></p>
                <p><a :href="`https://wa.me/${order.whatsapp_phone.replace(/\D/g, '')}`" target="_blank" rel="noopener">Contacter sur WhatsApp</a></p>
                <h2>Adresse</h2>
                <p>{{ order.district }}, {{ order.city }}</p>
                <p v-if="order.landmark">Repère : {{ order.landmark }}</p>
                <h2>Articles</h2>
                <ul><li v-for="(item, index) in order.items" :key="index">{{ item.quantity }} × {{ item.name }}<small v-if="item.variant"> · {{ item.variant }}</small></li></ul>
                <div class="courier-collection-due"><b>À encaisser : {{ new Intl.NumberFormat('fr-FR').format(order.total) }} XOF</b><span>Mode choisi : {{ order.cod_payment_type === 'mobile_money' ? 'Mobile Money' : 'Espèces' }}</span></div>
                <p v-if="order.status === 'delivered'" class="courier-delivered-note">Livraison confirmée le {{ order.delivered_at }}. Paiement enregistré comme encaissé. Merci.</p>
                <form v-else-if="active" class="courier-proof-form" @submit.prevent="submit">
                    <h2>Confirmer la livraison</h2>
                    <label class="terms-choice"><input v-model="form.payment_received" type="checkbox" required><span>J’ai encaissé {{ new Intl.NumberFormat('fr-FR').format(order.total) }} XOF selon le mode indiqué.</span></label>
                    <small v-if="form.errors.payment_received" class="field-error">{{ form.errors.payment_received }}</small>
                    <label class="form-field">Photo de preuve (JPEG, PNG ou WebP, 5 Mo maximum)<input type="file" accept="image/jpeg,image/png,image/webp" required @change="chooseProof"><small v-if="form.errors.proof">{{ form.errors.proof }}</small></label>
                    <label class="terms-choice"><input v-model="form.confirmation" type="checkbox" required><span>Je confirme avoir remis la commande au client.</span></label>
                    <small v-if="form.errors.confirmation" class="field-error">{{ form.errors.confirmation }}</small>
                    <button class="button button-dark" type="submit" :disabled="form.processing || !form.proof">{{ form.processing ? 'Enregistrement…' : 'Confirmer comme livrée' }} <span>→</span></button>
                </form>
                <p v-else class="courier-delivered-note">La course sera disponible ici dès qu’elle passera au statut « En livraison ».</p>
            </section>
        </main>
        <StoreFooter />
    </div>
</template>
