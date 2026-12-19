<script setup>
import { computed, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AdminLayout from '../../../Components/AdminLayout.vue';

const props = defineProps({ order: { type: Object, required: true }, statusOptions: { type: Object, required: true }, couriers: { type: Array, required: true } });
const statuses = {
    awaiting_payment: 'En attente de paiement', awaiting_confirmation: 'À confirmer', paid: 'Payée',
    preparing: 'En préparation', out_for_delivery: 'En livraison', delivered: 'Livrée', cancelled: 'Annulée',
};
const form = useForm({ status: props.order.status, courier_id: props.order.courier_id ?? '', internal_note: props.order.internal_note ?? '', mark_payment_received: false, delivery_fee: props.order.delivery_fee ?? 0, delivery_quote_confirmed: props.order.delivery_quote_confirmed ?? true });
const selectableStatuses = computed(() => {
    const available = props.statusOptions[props.order.status] ?? [];
    return props.order.is_outside_coverage && !form.delivery_quote_confirmed
        ? available.filter((status) => !['preparing', 'out_for_delivery', 'delivered'].includes(status))
        : available;
});
const money = (amount) => new Intl.NumberFormat('fr-FR').format(amount);
const copied = ref(false);

function save() {
    form.patch(`/admin/commandes/${props.order.id}`, { preserveScroll: true });
}

async function copyCourierLink() {
    await navigator.clipboard.writeText(props.order.courier_portal_url);
    copied.value = true;
}
</script>

<template>
    <AdminLayout :title="`Commande ${order.number}`">
        <div class="admin-order-detail-grid">
            <section class="admin-panel">
                <div class="admin-panel-heading"><div><h2>Articles commandés</h2><p>Enregistrée le {{ order.created_at }}</p></div><a href="/admin/commandes">Retour aux commandes</a></div>
                <div class="admin-order-lines"><article v-for="(item, index) in order.items" :key="index"><div><b>{{ item.quantity }} × {{ item.name }}</b><small v-if="item.variant">{{ item.variant }}</small></div><span>{{ money(item.line_total) }} XOF</span></article></div>
                <div class="checkout-line"><span>Sous-total</span><b>{{ money(order.subtotal) }} XOF</b></div>
                <div v-if="order.discount_amount" class="checkout-line"><span>Remise pack</span><b>− {{ money(order.discount_amount) }} XOF</b></div>
                <div class="checkout-line"><span>Livraison</span><b>{{ order.is_outside_coverage && !order.delivery_quote_confirmed ? 'Frais à confirmer' : order.delivery_fee > 0 ? `${money(order.delivery_fee)} XOF` : 'Gratuite' }}</b></div>
                <div class="checkout-line"><span>Paiement à la livraison</span><b>{{ order.cod_payment_type === 'mobile_money' ? 'Mobile Money' : 'Espèces' }}</b></div>
                <div class="checkout-line"><span>Encaissement</span><b>{{ order.payment_status === 'received' ? `Reçu le ${order.payment_received_at}` : 'En attente du livreur' }}</b></div>
                <div class="checkout-grand-total"><span>{{ order.is_outside_coverage && !order.delivery_quote_confirmed ? 'Total produits provisoire' : 'Total' }}</span><strong>{{ money(order.total) }} XOF</strong></div>
            </section>

            <section class="admin-panel">
                <div class="admin-panel-heading"><div><h2>Client et livraison</h2><p>Adresse et coordonnées de la commande.</p></div></div>
                <p v-if="order.is_outside_coverage && !order.delivery_quote_confirmed" class="order-demo-note">Hors zone gratuite : contacte le client pour confirmer la possibilité de livraison et son coût avant de passer la commande en préparation.</p>
                <dl class="admin-order-contact"><dt>Nom</dt><dd>{{ order.customer_name }}</dd><dt>E-mail</dt><dd><a :href="`mailto:${order.customer_email}`">{{ order.customer_email || 'Non renseigné' }}</a></dd><dt>Numéro de téléphone</dt><dd><a :href="`tel:${order.phone}`">{{ order.phone }}</a></dd><dt>Ville</dt><dd>{{ order.city }}</dd><dt>Quartier</dt><dd>{{ order.district }}</dd><dt>Repère</dt><dd>{{ order.landmark || 'Non renseigné' }}</dd></dl>
            </section>
        </div>

        <form class="admin-panel admin-order-management" @submit.prevent="save">
            <div class="admin-panel-heading"><div><h2>Traitement de la commande</h2><p>Modifie le statut, affecte un livreur et ajoute une note interne.</p></div></div>
            <div class="account-form-grid">
                <label class="form-field">Statut<select v-model="form.status"><option v-for="status in selectableStatuses" :key="status" :value="status">{{ statuses[status] }}</option></select><small v-if="form.errors.status">{{ form.errors.status }}</small></label>
                <label class="form-field">Livreur<select v-model="form.courier_id"><option value="">Aucun livreur affecté</option><option v-for="courier in couriers" :key="courier.id" :value="courier.id">{{ courier.name }} · {{ courier.phone }}</option></select><small v-if="form.errors.courier_id">{{ form.errors.courier_id }}</small></label>
                <label class="form-field form-field-wide">Note interne<textarea v-model="form.internal_note" rows="4" maxlength="5000" placeholder="Note visible uniquement par l’équipe YACHZ"></textarea><small v-if="form.errors.internal_note">{{ form.errors.internal_note }}</small></label>
            </div>
            <div v-if="order.is_outside_coverage" class="outside-delivery-quote">
                <h3>Livraison hors des trois villes gratuites</h3>
                <p>Vérifie la disponibilité, puis contacte le client pour convenir des frais avant de confirmer le devis.</p>
                <label class="form-field">Frais de livraison convenus (XOF)<input v-model.number="form.delivery_fee" type="number" min="0" required><small v-if="form.errors.delivery_fee">{{ form.errors.delivery_fee }}</small></label>
                <label class="admin-checkbox"><input v-model="form.delivery_quote_confirmed" type="checkbox"><span>Disponibilité et frais confirmés avec le client</span></label>
                <small v-if="form.errors.delivery_quote_confirmed" class="field-error">{{ form.errors.delivery_quote_confirmed }}</small>
            </div>
            <label v-if="order.payment_method === 'cod'" class="admin-checkbox order-payment-check"><input v-model="form.mark_payment_received" type="checkbox" :disabled="order.payment_status === 'received'">{{ order.payment_status === 'received' ? `Paiement encaissé le ${order.payment_received_at}` : 'Confirmer l’encaissement du paiement par le livreur' }}</label>
            <small v-if="form.errors.mark_payment_received" class="field-error">{{ form.errors.mark_payment_received }}</small>
            <button class="button button-dark" type="submit" :disabled="form.processing">{{ form.processing ? 'Enregistrement…' : 'Enregistrer les changements' }} <AppArrowIcon /></button>
        </form>
        <section v-if="order.courier_portal_url || order.delivery_proof_url" class="admin-panel courier-order-links">
            <h2>Suivi de la livraison</h2>
            <p v-if="order.courier_portal_url">Partage ce lien avec le livreur pour afficher les coordonnées du client et confirmer la livraison avec une photo.</p>
            <div class="courier-order-actions">
                <button v-if="order.courier_portal_url" class="button button-dark" type="button" @click="copyCourierLink">{{ copied ? 'Lien copié' : 'Copier le lien du livreur' }}</button>
                <a v-if="order.delivery_proof_url" class="text-link" :href="order.delivery_proof_url" target="_blank" rel="noopener">Voir la preuve de livraison <AppArrowIcon /></a>
            </div>
        </section>
    </AdminLayout>
</template>
