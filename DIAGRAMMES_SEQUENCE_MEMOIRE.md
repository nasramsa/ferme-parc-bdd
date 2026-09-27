# 📊 Diagrammes de Séquence UML (Versions Épurées & Faciles à Tracer)
**Projet :** Système de Gestion — Ferme & Parc Écologique BDD  
**Cadre :** Mémoire de Licence MIAGE  
**Format :** Diagrammes synthétiques (8 à 12 messages max par scénario), lisibles et faciles à reproduire.

---

## 💡 Principes de Clarté Adoptés
* **3 à 4 participants maximum par diagramme :** `Acteur` $\longrightarrow$ `Interface (IHM)` $\longrightarrow$ `Contrôleur` $\longrightarrow$ `BDD MySQL`.
* **Requêtes SQL courtes et percutantes :** L'essentiel de la persistance sans listes de colonnes interminables.
* **Barres d'activation directes :** Un appel synchrone (`->`), une réponse immédiate (`-->`).

---

---

# [SD-AUTH] — Authentification de l'Utilisateur

### 📝 Déroulement
1. L'utilisateur saisit son email et mot de passe.
2. Le système vérifie les identifiants en base (`SELECT`).
3. Si le mot de passe est valide, le système charge les rôles et ouvre la session.

```plantuml
@startuml
skinparam style strictuml
skinparam sequenceMessageAlign center
skinparam responseMessageBelowArrow true

actor "Utilisateur" as User
boundary "Interface Login" as UI
control "Authentification" as Ctrl
database "MySQL" as BDD

title SD-AUTH : Authentification

autonumber

User -> UI : Saisir email et mot de passe
activate UI

UI -> Ctrl : login(email, password)
activate Ctrl

Ctrl -> BDD : SELECT id, password FROM users WHERE email = ?
activate BDD
BDD --> Ctrl : Données utilisateur (hash)
deactivate BDD

alt Mot de passe incorrect
    Ctrl --> UI : Erreur ("Identifiants invalides")
    UI --> User : Afficher message d'erreur
else Mot de passe correct
    Ctrl -> BDD : SELECT role FROM roles WHERE user_id = ?
    activate BDD
    BDD --> Ctrl : Rôle (Admin, Vétérinaire, etc.)
    deactivate BDD

    Ctrl -> Ctrl : Créer la session utilisateur
    Ctrl --> UI : Redirection (Tableau de bord)
    deactivate Ctrl
    UI --> User : Afficher espace de travail
    deactivate UI
end

@enduml
```

---

---

# [SD-01] — Enregistrement d'une Vente & Facture PDF

### 📝 Déroulement
1. Le commercial choisit l'article : le prix catalogue fixe est chargé en lecture seule.
2. Il saisit la quantité et l'acompte : le reliquat est calculé automatiquement.
3. La vente est insérée en base (`INSERT`), le stock ou le statut est mis à jour (`UPDATE`).
4. La facture PDF A4 est générée et téléchargée.

```plantuml
@startuml
skinparam style strictuml
skinparam sequenceMessageAlign center
skinparam responseMessageBelowArrow true

actor "Commercial" as User
boundary "Interface Vente" as UI
control "Contrôleur Vente" as Ctrl
database "MySQL" as BDD
boundary "Service PDF" as PDF

title SD-01 : Enregistrement d'une Vente & Facture PDF

autonumber

User -> UI : Choisir l'article (Animal ou Produit)
activate UI
UI -> Ctrl : getPrixCatalogue(article_id)
activate Ctrl
Ctrl -> BDD : SELECT prix FROM catalogue WHERE id = ?
activate BDD
BDD --> Ctrl : Prix unitaire fixe
deactivate BDD
Ctrl --> UI : Transmettre prix catalogue
deactivate Ctrl
UI -> UI : Afficher prix verrouillé (readonly)

User -> UI : Saisir quantité et acompte versé
UI -> UI : Calcul auto : Reliquat = (Prix * Qté) - Acompte
User -> UI : Cliquer sur "Enregistrer la vente"

UI -> Ctrl : storeVente(article_id, qte, acompte, reliquat)
activate Ctrl

Ctrl -> BDD : INSERT INTO ventes (prix, qte, acompte, reliquat) VALUES (...)
activate BDD
BDD --> Ctrl : ID_vente généré
deactivate BDD

alt Vente Animal
    Ctrl -> BDD : UPDATE animals SET statut = 'vendu' WHERE id = ?
    activate BDD
    BDD --> Ctrl : OK
    deactivate BDD
else Vente Produit
    Ctrl -> BDD : UPDATE produits SET stock = stock - ? WHERE id = ?
    activate BDD
    BDD --> Ctrl : OK
    deactivate BDD
end

Ctrl --> UI : Confirmation vente enregistrée
deactivate Ctrl
UI --> User : Afficher détail de la vente

== Génération de la Facture ==

User -> UI : Cliquer sur "Télécharger Facture PDF"
UI -> Ctrl : exportPDF(vente_id)
activate Ctrl
Ctrl -> BDD : SELECT * FROM ventes JOIN clients WHERE id = ?
activate BDD
BDD --> Ctrl : Données complètes
deactivate BDD

Ctrl -> PDF : GenererFacture(données, logo)
activate PDF
PDF --> Ctrl : Fichier PDF (1 page A4)
deactivate PDF

Ctrl --> UI : Télécharger facture
deactivate Ctrl
UI --> User : Délivrer le fichier PDF
deactivate UI

@enduml
```

---

---

# [SD-02] — Réservation d'une Visite & Validation

### 📝 Déroulement
1. Le visiteur réserve sur la vitrine (date, personnes, contact) $\rightarrow$ enregistrement au statut `en_attente`.
2. L'administrateur consulte ses demandes et clique sur "Confirmer".
3. La visite passe à `confirmee` en base et un email est envoyé au visiteur.

```plantuml
@startuml
skinparam style strictuml
skinparam sequenceMessageAlign center
skinparam responseMessageBelowArrow true

actor "Visiteur" as Client
boundary "Vitrine Web" as Web
control "Contrôleur Visite" as Ctrl
database "MySQL" as BDD
boundary "Service Email" as Mail
actor "Administrateur" as Admin
boundary "Back-office" as AdminUI

title SD-02 : Réservation de Visite & Confirmation

autonumber

== 1. Réservation en ligne ==

Client -> Web : Saisir date, effectif et coordonnées
activate Web
Web -> Ctrl : reserverVisite(données)
activate Ctrl

Ctrl -> BDD : INSERT INTO visites (date, nb_personnes, statut='en_attente')
activate BDD
BDD --> Ctrl : Confirmation
deactivate BDD

Ctrl --> Web : Réservation enregistrée
deactivate Ctrl
Web --> Client : Message de confirmation préliminaire
deactivate Web

== 2. Validation Administrative ==

Admin -> AdminUI : Consulter les visites en attente
activate AdminUI
AdminUI -> Ctrl : getVisitesEnAttente()
activate Ctrl
Ctrl -> BDD : SELECT * FROM visites WHERE statut = 'en_attente'
activate BDD
BDD --> Ctrl : Liste des réservations
deactivate BDD
Ctrl --> AdminUI : Afficher réservations
deactivate Ctrl

Admin -> AdminUI : Cliquer sur "Confirmer"
AdminUI -> Ctrl : confirmerVisite(visite_id)
activate Ctrl

Ctrl -> BDD : UPDATE visites SET statut = 'confirmee' WHERE id = ?
activate BDD
BDD --> Ctrl : OK
deactivate BDD

Ctrl -> Mail : envoyerEmailConfirmation(client_email)
activate Mail
Mail --> Client : Réception email avec billet
Mail --> Ctrl : Email envoyé
deactivate Mail

Ctrl --> AdminUI : Planning actualisé
deactivate Ctrl
AdminUI --> Admin : Afficher confirmation
deactivate AdminUI

@enduml
```

---

---

# [SD-03] — Enregistrement d'un Soin Vétérinaire

### 📝 Déroulement
1. Le vétérinaire sélectionne l'animal et saisit le soin (diagnostic, traitement).
2. Le système insère le soin (`INSERT INTO soins`), met à jour l'animal (`UPDATE animals`) et écrit dans le journal d'audit (`INSERT INTO activity_logs`).

```plantuml
@startuml
skinparam style strictuml
skinparam sequenceMessageAlign center
skinparam responseMessageBelowArrow true

actor "Vétérinaire" as Vet
boundary "Interface Soins" as UI
control "Contrôleur Soins" as Ctrl
database "MySQL" as BDD

title SD-03 : Enregistrement d'un Soin Vétérinaire

autonumber

Vet -> UI : Ouvrir formulaire de soin
activate UI
UI -> Ctrl : getAnimaux()
activate Ctrl
Ctrl -> BDD : SELECT id, nom FROM animals WHERE statut != 'vendu'
activate BDD
BDD --> Ctrl : Liste des animaux
deactivate BDD
Ctrl --> UI : Afficher formulaire pré-rempli
deactivate Ctrl

Vet -> UI : Saisir diagnostic, traitement et observations
Vet -> UI : Cliquer sur "Enregistrer le soin"

UI -> Ctrl : storeSoin(animal_id, diagnostic, traitement)
activate Ctrl

Ctrl -> BDD : INSERT INTO soins (animal_id, diagnostic, traitement, date) VALUES (...)
activate BDD
BDD --> Ctrl : ID_soin généré
deactivate BDD

Ctrl -> BDD : UPDATE animals SET statut = 'en_soin' WHERE id = ?
activate BDD
BDD --> Ctrl : OK
deactivate BDD

Ctrl -> BDD : INSERT INTO activity_logs (action='soin_créé', user_id, ...) VALUES (...)
activate BDD
BDD --> Ctrl : OK
deactivate BDD

Ctrl --> UI : Soin enregistré avec succès
deactivate Ctrl
UI --> Vet : Carnet de santé de l'animal actualisé
deactivate UI

@enduml
```

---

---

# [SD-04] — Traitement d'une Demande & Ordre de Mission

### 📝 Déroulement
1. Le superviseur sélectionne une demande client reçue.
2. Il affecte un chauffeur disponible et un véhicule.
3. Le système crée l'ordre de mission (`INSERT`) et passe la demande à `traitee` (`UPDATE`).

```plantuml
@startuml
skinparam style strictuml
skinparam sequenceMessageAlign center
skinparam responseMessageBelowArrow true

actor "Superviseur" as Admin
boundary "Interface Mission" as UI
control "Contrôleur Logistique" as Ctrl
database "MySQL" as BDD

title SD-04 : Traitement de Demande & Ordre de Mission

autonumber

Admin -> UI : Sélectionner une demande reçue
activate UI
UI -> Ctrl : getRessourcesDisponibles(demande_id)
activate Ctrl

Ctrl -> BDD : SELECT id, nom FROM employes WHERE statut = 'actif'
activate BDD
BDD --> Ctrl : Liste des chauffeurs
deactivate BDD

Ctrl --> UI : Afficher formulaire avec chauffeurs et véhicule
deactivate Ctrl

Admin -> UI : Assigner chauffeur, véhicule, dates et trajet
Admin -> UI : Cliquer sur "Valider l'ordre de mission"

UI -> Ctrl : storeMission(demande_id, employe_id, vehicule, dates)
activate Ctrl

Ctrl -> BDD : INSERT INTO ordre_missions (demande_id, employe_id, vehicule, dates) VALUES (...)
activate BDD
BDD --> Ctrl : ID_mission créé
deactivate BDD

Ctrl -> BDD : UPDATE demandes SET statut = 'traitee' WHERE id = ?
activate BDD
BDD --> Ctrl : Statut mis à jour
deactivate BDD

Ctrl --> UI : Mission créée avec succès
deactivate Ctrl
UI --> Admin : Afficher récapitulatif de l'ordre de mission
deactivate UI

@enduml
```

---

---

# [SD-05] — Sortie de Stock & Alerte Critique

### 📝 Déroulement
1. Le magasinier saisit une sortie de produit.
2. Le système vérifie si le stock est suffisant (`alt`).
3. Si oui, le stock est décrémenté ; et si le seuil d'alerte est atteint (`opt`), une alerte est émise.

```plantuml
@startuml
skinparam style strictuml
skinparam sequenceMessageAlign center
skinparam responseMessageBelowArrow true

actor "Magasinier" as User
boundary "Interface Stock" as UI
control "Contrôleur Stock" as Ctrl
database "MySQL" as BDD
boundary "Système Alerte" as Alert

title SD-05 : Sortie de Stock & Alerte Critique

autonumber

User -> UI : Saisir sortie (produit_id, quantité)
activate UI
User -> UI : Cliquer sur "Valider la sortie"

UI -> Ctrl : storeMouvement(produit_id, qte, type='sortie')
activate Ctrl

Ctrl -> BDD : SELECT stock, seuil_alerte FROM produits WHERE id = ?
activate BDD
BDD --> Ctrl : stock_actuel, seuil
deactivate BDD

alt Quantité demandée > stock_actuel
    Ctrl --> UI : Erreur ("Stock insuffisant")
    UI --> User : Afficher message d'erreur bloquant
else Quantité demandée <= stock_actuel
    Ctrl -> BDD : INSERT INTO mouvement_stocks (produit_id, qte, type='sortie') VALUES (...)
    activate BDD
    BDD --> Ctrl : OK
    deactivate BDD

    Ctrl -> BDD : UPDATE produits SET stock = stock - ? WHERE id = ?
    activate BDD
    BDD --> Ctrl : Stock mis à jour
    deactivate BDD

    opt Nouveau stock <= seuil_alerte
        Ctrl -> Alert : envoyerNotificationRupture(produit_id)
        activate Alert
        Alert --> Ctrl : Alerte émise
        deactivate Alert
    end

    Ctrl --> UI : Mouvement validé
    deactivate Ctrl
    UI --> User : Afficher nouveau niveau de stock
    deactivate UI
end

@enduml
```
