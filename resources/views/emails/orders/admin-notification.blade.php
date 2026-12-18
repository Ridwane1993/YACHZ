<x-mail::message>
# Nouvelle commande à traiter

La commande **{{ $order->order_number }}** vient d’être enregistrée. Son statut est « À confirmer ».

**Client :** {{ $order->customer_name }}  
**Téléphone :** {{ $order->phone }}  
**E-mail :** {{ $order->customer_email }}  
**Adresse :** {{ $order->city }}, {{ $order->district }}{{ $order->landmark ? ' · '.$order->landmark : '' }}

## Articles commandés

@foreach ($order->items as $item)
- {{ $item->quantity }} × {{ $item->product_name }} — {{ number_format($item->line_total, 0, ',', ' ') }} FCFA{{ $item->variant ? ' ('.$item->variant.')' : '' }}
@endforeach

**Sous-total :** {{ number_format($order->subtotal, 0, ',', ' ') }} FCFA  
@if ($order->discount_amount > 0)
**Remise :** − {{ number_format($order->discount_amount, 0, ',', ' ') }} FCFA  
@endif
@if ($order->is_outside_coverage && ! $order->delivery_quote_confirmed)
**Livraison :** hors zone, disponibilité et frais à confirmer avec le client  
**Total provisoire hors livraison :** {{ number_format($order->total, 0, ',', ' ') }} FCFA
@else
**Livraison :** {{ $order->is_outside_coverage ? number_format($order->delivery_fee, 0, ',', ' ').' FCFA' : 'gratuite' }}  
**Total :** {{ number_format($order->total, 0, ',', ' ') }} FCFA
@endif
@if (! $order->is_demo)
**Paiement prévu :** à la livraison, en {{ $order->cod_payment_type === 'mobile_money' ? 'Mobile Money' : 'espèces' }}
@endif

<x-mail::button :url="$adminOrderUrl">
Voir la commande dans l’administration
</x-mail::button>
</x-mail::message>
