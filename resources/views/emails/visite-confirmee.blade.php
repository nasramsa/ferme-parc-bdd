@component('mail::message')
# Votre visite est confirmée ! 🎉

Bonjour,

Nous avons le plaisir de confirmer votre visite à la **Ferme Parc BDD**.

**Détails confirmés :**

| | |
|---|---|
| **Groupe** | {{ $visite->nom_groupe }} |
| **Date** | {{ $visite->date->format('d/m/Y') }} |
| **Nombre de personnes** | {{ $visite->nombre_personnes }} |

**Informations pratiques :**
- Adresse : Bayakh, Thiès, Sénégal
- Horaires d'accueil : 8h00 – 17h00
- Merci d'arriver 10 minutes avant l'heure prévue

Nous vous attendons avec impatience !

@component('mail::button', ['url' => route('vitrine.contact'), 'color' => 'green'])
Nous contacter si besoin
@endcomponent

Cordialement,
**L'équipe Ferme Parc BDD**
@endcomponent