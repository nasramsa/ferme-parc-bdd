@component('mail::message')
# Demande de visite reçue ✅

Bonjour,

Nous avons bien reçu votre demande de visite à la **Ferme Parc BDD**.

**Récapitulatif de votre demande :**

| | |
|---|---|
| **Groupe** | {{ $visite->nom_groupe }} |
| **Date souhaitée** | {{ $visite->date->format('d/m/Y') }} |
| **Nombre de personnes** | {{ $visite->nombre_personnes }} |
| **Type** | {{ ucfirst($visite->type_visiteur) }} |

Notre équipe examinera votre demande et vous contactera sous **48 heures** pour confirmer la date.

@component('mail::button', ['url' => route('vitrine.contact'), 'color' => 'green'])
Nous contacter
@endcomponent

Cordialement,
**L'équipe Ferme Parc BDD**
Bayakh, Sénégal
@endcomponent