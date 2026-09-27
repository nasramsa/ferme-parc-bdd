# 🛠️ Corrections & Ajustements du Diagramme de Classes et des Use Cases
**Document :** Recommandations suite aux retours de l'encadreur (M. Jean Lefort MBODJI)  
**Projet :** Système de Gestion — Ferme & Parc Écologique BDD  
**Cadre :** Mémoire de Licence MIAGE  

---

## 📌 1. Analyse des Remarques de l'Encadrant

Votre encadrant a mis le doigt sur **deux incohérences de modélisation classiques mais critiques** :

1. **L'absence de relation entre `User` et `Animal` dans le Diagramme de Classes (DC) :**  
   Dans votre DC, toutes les entités transactionnelles (`Soin`, `Vente`, `MouvementStock`, `OrdreMission`, `Demande`) sont reliées à `User`, **sauf la classe centrale `Animal`**.  
   👉 *Problème pour le jury :* « Qui enregistre l'animal dans le système ? Qui en est responsable ? Sans lien avec `User`, l'animal apparaît comme une entité orpheline créée par magie. »

2. **L'isolement artificiel du Use Case "Gestion des animaux" et le rôle du Vétérinaire :**  
   Séparer hermétiquement le cas d'utilisation "Gestion des animaux" et "Suivi sanitaire" crée un contresens métier :  
   👉 *Problème pour le jury :* Le vétérinaire n'administre pas des soins dans le vide, il intervient **directement sur un animal existant** (il consulte l'animal, examine ses antécédents, enregistre son soin et bascule son statut à `en_soin`).

---

---

## 🏗️ 2. Correction du Diagramme de Classes (DC)

### A. Modifications à apporter
1. **Ajout de l'association `User` $\longleftrightarrow$ `Animal` :**  
   - **Verbe de l'association :** `enregistre / gère`
   - **Cardinalités :**  
     - Côté `User` : `1` (Un animal est obligatoirement enregistré par un utilisateur habilité).
     - Côté `Animal` : `0..*` (Un utilisateur peut enregistrer 0 ou plusieurs animaux).
2. **Attribut de clé étrangère dans le MLD :**  
   Ajout de `#user_id` dans la table `animals`.

### B. Nouvelle Règle de Gestion à ajouter au Chapitre 4 (§ 4.2.2)
> **« RG-01 bis :** *Tout animal est obligatoirement enregistré dans le système par un utilisateur habilité (Administrateur ou Superviseur), assurant la traçabilité de sa création.* **»**

### C. Mise à jour du Modèle Relationnel (MLD - § 4.2.3)
$$\text{\textbf{animals}} \ (id, nom, sexe, date\_entree, pays\_origine, statut, prix, disponible\_vitrine, \#espece\_id, \#race\_id, \mathbf{\#user\_id})$$

---

### D. Code PlantUML du Diagramme de Classes Complet & Corrigé

```plantuml
@startuml
skinparam classAttributeIconSize 0
skinparam roundcorner 5
skinparam class {
    BackgroundColor #F8FAFC
    ArrowColor #1E293B
    BorderColor #334155
}

class User {
    - id : int
    - nom : string
    - prenom : string
    - email : string
    - password : string
    + getRole() : string
    + hasRole(role : string) : bool
}

class Animal {
    - id : int
    - nom : string
    - sexe : string
    - date_entree : date
    - pays_origine : string
    - statut : string
    - prix : float
    - disponible_vitrine : bool
    + setStatut(statut : string) : void
    + estDisponible() : bool
    + publierSurVitrine() : void
    + archiver() : void
}

class Categorie {
    - id : int
    - nom : string
    - description : string
}

class Espece {
    - id : int
    - nom : string
    - description : string
}

class Race {
    - id : int
    - nom : string
    - origine : string
}

class Soin {
    - id : int
    - date_soin : date
    - type_soin : string
    - diagnostic : text
    - traitement : text
    - cout : float
    - observations : text
}

class Vente {
    - id : int
    - date : date
    - type_vente : string
    - quantite : float
    - prix : float
    - acompte : float
    - reliquat : float
    + calculerTotal() : float
    + calculerSoldeAPayer() : float
    + numeroFacture() : string
}

class Client {
    - id : int
    - nom : string
    - prenom : string
    - contact : string
    - email : string
    - adresse : string
    - type : string
    - notes : text
}

class Produit {
    - id : int
    - nom : string
    - type : string
    - quantite_stock : float
    - seuil_alerte : float
    - unite : string
    - prix : float
    + estEnAlerte() : bool
}

class MouvementStock {
    - id : int
    - type_mouvement : string
    - quantite : float
    - motif : string
    - date_mouvement : date
}

class Visite {
    - id : int
    - nom : string
    - contact : string
    - email : string
    - date_visite : date
    - heure_visite : time
    - nombre_personnes : int
    - statut : string
}

class Demande {
    - id : int
    - type : string
    - objet : string
    - description : text
    - statut : string
}

class OrdreMission {
    - id : int
    - vehicule : string
    - destination : string
    - date_depart : date
    - date_retour : date
    - statut : string
}

class Employe {
    - id : int
    - nom : string
    - prenom : string
    - role : string
    - contact : string
}

class ActivityLog {
    - id : int
    - action : string
    - description : string
    - subject_type : string
    - created_at : datetime
}

' --- RELATIONS PRINCIPALES ---
Categorie "1" -- "0..*" Espece : regroupe >
Espece "1" -- "0..*" Race : décline >
Espece "1" -- "0..*" Animal : classifie >
Race "0..1" -- "0..*" Animal : affine >

' >>> CORRECTION MAJEURE DEMANDÉE PAR L'ENCADRANT <<<
User "1" -- "0..*" Animal : enregistre >

Animal "1" *-- "0..*" Soin : reçoit >
User "1" -- "0..*" Soin : administre >

User "1" -- "0..*" Vente : réalise >
Client "0..1" -- "0..*" Vente : achète >
Animal "0..1" -- "0..1" Vente : concerne >
Produit "0..1" -- "0..*" Vente : concerne >

Produit "1" -- "0..*" MouvementStock : fait l'objet >
User "1" -- "0..*" MouvementStock : effectue >

User "0..1" -- "0..*" Visite : valide >

Client "1" -- "0..*" Demande : formule >
User "1" -- "0..*" Demande : traite >
Demande "0..1" -- "0..*" OrdreMission : génère >
Employe "1" -- "0..*" OrdreMission : exécute >
User "1" -- "0..*" OrdreMission : ordonne >

User "1" -- "0..*" ActivityLog : déclenche >

@enduml
```

---

---

## 🎯 3. Correction & Unification des Cas d'Utilisation (Use Cases)

### A. Le Problème à corriger
Dans votre mémoire actuel, l'acteur `Vétérinaire` n'apparaît pas dans le Use Case "Gestion des animaux", ce qui donne l'impression qu'il n'a aucun rapport avec le cheptel.

### B. La Solution Académique Idéale
Il faut soit **unifier les cas d'utilisation du pôle animalier**, soit relier explicitement les 3 acteurs (`Administrateur`, `Superviseur`, `Vétérinaire`) autour de l'entité Animal avec les relations d'inclusion `<<include>>` et d'extension `<<extend>>`.

---

### C. Code PlantUML du Use Case Corrigé (Pôle Animalier & Santé)

Ce diagramme montre exactement la répartition des rôles demandée par votre encadrant :
* **L'Administrateur** a les pleins pouvoirs (Créer, Modifier, Supprimer, Publier sur vitrine, Exporter PDF).
* **Le Superviseur** a les droits opérationnels (Ajouter un animal, Consulter).
* **Le Vétérinaire** intervient sur la santé (Consulter antécédents, **Enregistrer un acte de soin** `<<include>>` Mettre à jour état de santé).

```plantuml
@startuml
skinparam style strictuml
skinparam roundcorner 8
skinparam actorStyle awesome

actor "Administrateur" as Admin
actor "Superviseur" as Superviseur
actor "Vétérinaire" as Veto

left to right direction

rectangle "Système de Gestion — Pôle Animal & Santé" {

    usecase "Enregistrer / Créer un animal" as UC_CreateAnimal
    usecase "Consulter la fiche & l'historique d'un animal" as UC_ConsulterAnimal
    usecase "Modifier une fiche animale" as UC_EditAnimal
    usecase "Supprimer / Archiver un animal" as UC_DeleteAnimal
    usecase "Publier / Retirer de la vitrine" as UC_Vitrine
    usecase "Exporter la fiche d'identification PDF" as UC_ExportPDF
    
    ' Cas d'utilisation vétérinaire
    usecase "Enregistrer un acte de soin" as UC_Soin
    usecase "Mettre à jour le statut sanitaire (en_soin / guéri)" as UC_StatutSante
    usecase "Consulter le carnet de santé global" as UC_CarnetSante

    ' Relations d'inclusion
    UC_Soin .> UC_StatutSante : <<include>>
    UC_Soin .> UC_ConsulterAnimal : <<include>>
    UC_ExportPDF .> UC_ConsulterAnimal : <<extend>>
}

' Associations Administrateur (Tous les droits)
Admin --> UC_CreateAnimal
Admin --> UC_ConsulterAnimal
Admin --> UC_EditAnimal
Admin --> UC_DeleteAnimal
Admin --> UC_Vitrine
Admin --> UC_ExportPDF
Admin --> UC_CarnetSante

' Associations Superviseur (Saisie et consultation)
Superviseur --> UC_CreateAnimal
Superviseur --> UC_ConsulterAnimal
Superviseur --> UC_ExportPDF

' Associations Vétérinaire (Domaine réservé santé)
Veto --> UC_ConsulterAnimal
Veto --> UC_Soin
Veto --> UC_CarnetSante

@enduml
```

---

---

## 📝 4. Textes d'accompagnement à intégrer dans le Mémoire

### A. Remplacement du paragraphe du Chapitre 4 (§ 4.1, Gestion des animaux et Suivi sanitaire)
Vous pouvez remplacer les paragraphes séparés [317] et [319] par cette présentation articulée et cohérente :

```text
4.1.1. Pôle Animalier et Suivi Sanitaire (Figure 1 et Figure 2)

Le module animalier constitue le cœur opérationnel de la Ferme Parc BDD. Il articule les prérogatives des trois acteurs du système autour de l'animal :

- L'Administrateur dispose d'une maîtrise complète : création, modification, suppression, décision de publication sur la vitrine publique et export de la fiche d'identification au format PDF.
- Le Superviseur intervient dans la saisie courante : enregistrement des nouveaux arrivages d'animaux et consultation des fiches existantes.
- Le Vétérinaire dispose d'un périmètre d'intervention spécialisé : il accède en consultation aux dossiers des animaux, consigne les actes médicaux (traitements, vaccinations, chirurgies) et met à jour leur carnet de santé. L'enregistrement d'un soin inclut obligatoirement la consultation préalable de la fiche animale (relation <<include>>) et déclenche l'actualisation automatique de son état sanitaire.
```

### B. Ajout dans la Description des Classes (§ 4.2.1, Pôle animal et santé)
```text
Pôle animal et santé (Animal, Soin, Media, User) :
Animal est la classe centrale du domaine. Elle est obligatoirement rattachée à la classe User qui matérialise l'utilisateur (Administrateur ou Superviseur) ayant créé la fiche dans le système, garantissant ainsi l'imputabilité et la traçabilité des entrées d'animaux. Soin enregistre les interventions médicales et entretient une double relation avec Animal (sujet du soin) et User (vétérinaire praticien).
```
