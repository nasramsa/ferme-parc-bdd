@component('mail::message')
# ⚠️ Alerte — Stock bas

Bonjour,

Le stock du produit **{{ $produit->nom }}** est passé sous le seuil d'alerte.

| | |
|---|---|
| **Produit** | {{ $produit->nom }} |
| **Stock actuel** | {{ $produit->quantite_stock }} {{ $produit->unite }} |
| **Seuil d'alerte** | {{ $produit->seuil_alerte }} {{ $produit->unite }} |

Un réapprovisionnement est recommandé dès que possible.

@component('mail::button', ['url' => url('/admin/mouvements/create'), 'color' => 'red'])
Enregistrer un réapprovisionnement
@endcomponent

Cordialement,
**Système Ferme Parc BDD**
@endcomponent