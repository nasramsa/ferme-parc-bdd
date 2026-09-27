# 🎓 Synthèse d'Évolution du Projet & Guide pour le Mémoire MIAGE
**Projet :** Système d'Information & Gestion Intégrée — *Ferme & Parc Écologique BDD*  
**Diplôme :** Licence MIAGE (Méthodes Informatiques Appliquées à la Gestion des Entreprises)  
**Date de mise à jour :** Septembre 2026  

---

## 📌 1. Contexte & Problématique Métier Initiale

Dans le cadre de l'exploitation de la ferme-parc, deux faiblesses majeures avaient été identifiées lors de l'audit fonctionnel :
1. **Vulnérabilité financière sur la saisie des ventes :** Le prix unitaire était saisi librement par l'opérateur, créant un risque d'erreur humaine, de fraude ou d'incohérence par rapport aux tarifs officiels.
2. **Absence de formalisation comptable :** Les transactions n'émettaient aucun document justificatif normé (facture/reçu) pour les clients.
3. **Incomplétude des données clients :** Absence de localisation géographique (adresse) empêchant la facturation formelle.

---

## 🛠️ 2. Évolutions Fonctionnelles & Techniques Réalisées

### A. Fiabilisation du Catalogue & Intégrité des Prix
* **Évolution BDD :** Ajout de la colonne `prix` (FCFA) dans la table `animals` (migration `add_prix_to_animals_table`).
* **Règle de gestion (RG-01) :** Le prix d'un animal ou d'un produit est **défini en amont dans son catalogue** (fiche animal/produit).
* **Verrouillage IHM :** Dans le formulaire de vente (`ventes/create`), le champ du prix unitaire est **en lecture seule** (`readonly`), alimenté automatiquement dès la sélection de l'article via JavaScript. Côté serveur, le contrôleur récupère directement le prix depuis la base de données, rendant impossible toute falsification client.

### B. Gestion de l'Acompte et Automatisation du Reliquat
* **Évolution BDD :** Ajout des colonnes `acompte` et `reliquat` dans la table `ventes`.
* **Règle de gestion (RG-02) :**
  $$\text{Total Brut} = \text{Prix Catalogue} \times \text{Quantité}$$
  $$\text{Reliquat (Solde dû)} = \max(0, \text{Total Brut} - \text{Acompte})$$
* **Dynamisme IHM :** Le reliquat est calculé et actualisé **en direct** sans rechargement de page. Si le client règle la totalité, le reliquat passe automatiquement à `0 FCFA`.

### C. Module d'Édition de Facture PDF (Sans alourdir le Diagramme de Classes)
* **Choix architectural MIAGE :** La facture est conçue comme une **vue projetée et certifiée de l'entité `Vente`**. Cela évite d'ajouter une entité `Facture` redondante dans le Diagramme de Classes, car toute vente valide engendre son numéro unique séquentiel (`FACT-AAAA-XXXXX`).
* **Conception PDF (`Barryvdh\DomPDF`) :**
  - Respect strict du gabarit graphique de l'entreprise (en-tête, tableau vert émeraude `#047857`, bloc totaux, pied de page légal).
  - Injection du logo officiel en **Base64** pour garantir le rendu sans dépendance d'accès filesystem externe.
  - Calibrage millimétré pour un rendu **garanti sur 1 seule page A4**.

### D. Refonte du Répertoire Clients & Traçabilité
* **Évolution BDD :** Ajout de la colonne `adresse` dans la table `clients` (migration `add_adresse_to_clients_table`).
* **Intégration documentaire :** L'adresse du client remonte automatiquement dans le bloc destinataire de la facture PDF.
* **Ergonomie :** Restauration d'actions explicites (`Voir`, `Modifier`, `Supprimer`) et recherche multi-critères (nom, téléphone, email, adresse).

### E. Professionnalisation de l'Interface Utilisateur (UI/UX)
* Élimination complète des emojis dans le back-office et les vues PDF (qui provoquaient des caractères `?` en encodage PDF).
* Remplacement par des **icônes vectorielles SVG (Heroicons)** intégrées au design system Tailwind CSS.

---

## 📐 3. Justification pour la Soutenance du Mémoire

| Question prévisible du Jury | Réponse / Argumentaire MIAGE |
| :--- | :--- |
| *« Pourquoi ne pas avoir créé une table `Facture` séparée ? »* | *« Une facture n'a pas d'existence métier autonome dans ce périmètre : elle représente l'état financier immuable d'une vente à un instant $T$. Ajouter une entité `Facture` aurait introduit une redondance 1:1 inutile. Nous avons appliqué le principe de responsabilité unique en générant la facture comme un état imprimable (document sortant) à partir des données transactionnelles de la `Vente`. »* |
| *« Comment avez-vous garanti l'intégrité des prix ? »* | *« Par une double barrière : côté client (champ `readonly` et alimentation événementielle JS depuis le catalogue) et côté serveur (le `VenteController` ne fait pas confiance aux données soumises et recharge le prix depuis l'entité `Animal` ou `Produit` dans une transaction SQL isolée). »* |
| *« Quelle est votre gestion de la dette client ? »* | *« Le champ `reliquat` permet de suivre instantanément le solde à recouvrer. Le statut de l'acompte et du reliquat peut être réajusté lors d'un paiement ultérieur via la vue d'édition de la vente. »* |

---

## 📊 4. Synthèse des 5+1 Scénarios UML (Diagrammes de Séquence)

Ces diagrammes sont documentés et prêts à l'export dans `DIAGRAMMES_SEQUENCE_MEMOIRE.md` :

```
[SD-AUTH] ── Authentification & Contrôle d'Accès (RBAC) [Transversal]
   │
   ├── [SD-01] Vente avec Acompte & Facture PDF (Pilier Commerce)
   ├── [SD-02] Réservation de Visite & Confirmation Email (Pilier Vitrine/Relation Client)
   ├── [SD-03] Acte Médical & Carnet de Santé (Pilier Soins Vétérinaires / Audit)
   ├── [SD-04] Demande Client & Ordre de Mission (Pilier Logistique / RH)
   └── [SD-05] Sortie de Stock & Alerte Critique [alt/opt] (Pilier Gestion des Stocks)
```

1. **SD-AUTH (Référence transversale) :**  
   Vérification des identifiants $\rightarrow$ Récupération des permissions RBAC $\rightarrow$ Initialisation de la session utilisateur. Utilisé avec le fragment `ref` dans les autres diagrammes.
2. **SD-01 (Vente & Facture) :**  
   Sélection article $\rightarrow$ Récupération prix fixe $\rightarrow$ Calcul automatique Reliquat $\rightarrow$ Transaction SQL (Création vente + Décrémentation stock / Statut animal "vendu") $\rightarrow$ Compilation DomPDF A4.
3. **SD-02 (Réservation Visite) :**  
   Réservation vitrine (statut initial `en_attente`) $\rightarrow$ Notification administrateur $\rightarrow$ Confirmation dans le back-office $\rightarrow$ Bascule à `confirmée` $\rightarrow$ Envoi d'email automatique au visiteur.
4. **SD-03 (Soin Vétérinaire) :**  
   Vérification habilitation rôle $\rightarrow$ Saisie diagnostic/posologie $\rightarrow$ Mise à jour du carnet de santé de l'animal $\rightarrow$ Écriture dans le journal d'audit (`ActivityLog`).
5. **SD-04 (Demande & Ordre de Mission) :**  
   Consultation demande client $\rightarrow$ Vérification disponibilité chauffeurs/véhicules $\rightarrow$ Création de l'ordre de mission $\rightarrow$ Clôture de la demande au statut `traitée`.
6. **SD-05 (Sortie de Stock & Alerte) :**  
   Vérification de disponibilité $\rightarrow$ Fragment `alt` (Rejet si stock insuffisant / Sortie si suffisant) $\rightarrow$ Fragment `opt` (Émission d'alerte email/dashboard si $\text{Nouveau Stock} \le \text{Seuil Critique}$).

---

## 📋 5. Prompt de Contexte à Copier pour une autre IA

*Si vous devez échanger avec une autre instance d'IA pour rédiger des chapitres de votre mémoire, copiez-collez le bloc ci-dessous :*

```markdown
Voici le contexte technique et métier de mon projet de fin d'études de Licence MIAGE :
- Application : Ferme & Parc Écologique BDD (Application web Laravel 11 / MySQL / Tailwind CSS / DomPDF).
- Modules fonctionnels :
  1. Gestion des animaux (fiches, espèces, catégories, statut, prix catalogue).
  2. Suivi vétérinaire (carnet de santé, historique des soins, audit logs).
  3. Commerce & Stocks (produits, mouvements de stock avec alerte de seuil, ventes d'animaux/produits avec prix catalogue verrouillé, acompte, reliquat automatique, facture PDF 1 page).
  4. Relations clients & Visites (répertoire clients avec adresses, demandes de prestations, réservations en ligne avec workflow de validation et notifications email).
  5. Logistique & RH (ordres de mission avec affectation de chauffeur/véhicule).
- Choix de conception UML :
  * La facture est générée dynamiquement à partir de la Vente (pas de classe Facture redondante dans le DC).
  * Architecture 3-tiers modélisée en Diagrammes de Séquence à 4 niveaux : Acteur -> Interface -> Contrôleur -> Base de données.
  * 5 scénarios majeurs documentés : Vente/Facture (SD-01), Réservation visite (SD-02), Soin médical (SD-03), Ordre de mission (SD-04), Déstockage avec alerte critique (SD-05), précédés d'un diagramme d'authentification RBAC (SD-AUTH).
```
