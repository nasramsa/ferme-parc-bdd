{{-- resources/views/emails/visite-confirmee.blade.php --}}

@component('mail::message')
# Votre visite est confirmée !

Bonjour,

Nous avons le plaisir de confirmer votre visite à la **Ferme Parc BDD**.

**Détails confirmés :**
- Groupe : {{ $visite->nom_groupe }}
- Date : {{ $visite->date->format('d/m/Y') }}
- Nombre de personnes : {{ $visite->nombre_personnes }}

Nous vous attendons avec impatience !

@component('mail::button', ['url' => route('vitrine.contact')])
Nous contacter
@endcomponent

Cordialement,
**L'équipe Ferme Parc BDD**
@endcomponent