<x-mail::message>
# Bonjour {{ $order->customer_name }},

Nous avons bien pris en compte ta commande **{{ $order->order_number }}**. L’équipe YACHZ la vérifiera et te contactera pour la confirmer avant sa préparation.

@if ($order->is_outside_coverage && ! $order->delivery_quote_confirmed)
**Total provisoire, hors livraison :** {{ number_format($order->total, 0, ',', ' ') }} FCFA  
**Livraison hors zone :** disponibilité et frais à confirmer par YACHZ avant validation.  
@else
**Total de la commande :** {{ number_format($order->total, 0, ',', ' ') }} FCFA  
**Livraison :** {{ $order->is_outside_coverage ? number_format($order->delivery_fee, 0, ',', ' ').' FCFA' : 'gratuite à Cotonou, Abomey-Calavi et Porto-Novo' }}  
@endif
**Adresse :** {{ $order->city }}, {{ $order->district }}

@if ($order->is_outside_coverage && ! $order->delivery_quote_confirmed)
YACHZ te contactera pour convenir des frais et confirmer la possibilité de livraison avant de valider la commande.
@elseif (! $order->is_demo)
**À régler au livreur :** {{ number_format($order->total, 0, ',', ' ') }} FCFA, en {{ $order->cod_payment_type === 'mobile_money' ? 'Mobile Money' : 'espèces' }}.
@endif

<x-mail::button :url="$trackingUrl">
Suivre ma commande
</x-mail::button>

Le lien affichera les informations du livreur dès qu’il sera affecté à ta commande.

Merci,  
L’équipe YACHZ
</x-mail::message>
