{{-- resources/views/emails/visite-enregistree.blade.php --}}

@component('mail::message')
# Demande de visite reçue

Bonjour,

Nous avons bien reçu votre demande de visite à la **Ferme Parc BDD**.

**Détails de votre demande :**
- Groupe : {{ $visite->nom_groupe }}
- Date souhaitée : {{ $visite->date->format('d/m/Y') }}
- Nombre de personnes : {{ $visite->nombre_personnes }}

Nous vous contacterons sous 48h pour confirmer votre visite.

@component('mail::button', ['url' => config('app.url')])
Voir notre site
@endcomponent

Cordialement,
**L'équipe Ferme Parc BDD**
@endcomponent