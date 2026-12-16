# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion | DSP6 |
| Groupe (numéro ou nom) | 4989 , 4864 |
| Lien du dépôt Git | https://github.com/lucas-102/coop-rative-de-tracteur.git |
| SGBD choisi (MySQL ou PostgreSQL) | SQLite (fichier `database/tracteur.sqlite`) |
| Heure de début du TP | 8h45 |
| Heure de fin du TP |  |

### Membres du binôme

| Nom et prénom | Numéro d'étudiant | Adresse e-mail | Compte Git |
|---|---|---|---|
| Étudiant 1 | ETU4989 | sarobidylucas31@gmail.com | lucas-102 |
| Étudiant 2 | ETU4864 | rovaniainad@gmail.com | rovaniaina-sys |

---

## 2. Répartition du travail

Indiquer pour chaque étape le responsable principal, l'heure de début et l'heure de fin.

| Étape | Responsable (E1, E2 ou les deux) | Début | Fin | Terminée (oui, non, partielle) |
|---|---|---|---|---|
| 1. Conception et base de données | E1 | | | partielle |
| 2. Requêtes SQL : activité et bénéfices | E2 | | | partielle |
| 3. Pannes et disponibilité | les deux | | | non |
| 4. Salaire et pourcentages modifiables | | | | non |
| 5. Application web (3 pages) | E2 | | | partielle |
| Bonus : interventions les plus rentables | | | | non |
| Bonus : taux de pannes mensuel | | | | non |

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
| 09h31 | lucas-102 | test | création du journal |
| 10h49 | lucas-102 | test | identification du groupe |
| 11h58 | lucas-102 | base | journal |
| 12h06 | lucas-102 | projet | application et base de données |
| 13h12 | lucas-102 | ETU4989-ETU4864 | base de données et journal |
| 15h52 | rovaniaina-sys | test 4864 | application (`public/index.php`) |

---

## 3. Étape 1 – Conception et base de données

### 3.1 Tables identifiées

| Table | Rôle | Colonnes principales |
|---|---|---|
| tracteur | gérer les tracteurs | id, numero |
| chauffeur | gérer les chauffeurs | id, id_tracteur, nom, prenom |
| intervention | gérer les interventions | id_chauffeur, id_tracteur, parcelle, hectare, date_debut, date_fin, recette, gasoille (pas de colonne id) |

### 3.2 Schéma (MCD ou MLD)

Coller ici le schéma (image ou texte) :

```text
tracteur (id PK, numero)
chauffeur (id PK, id_tracteur, nom, prenom)
intervention (id_chauffeur, id_tracteur, parcelle, hectare,
              date_debut, date_fin, recette, gasoille)

Liens logiques (aucune clé étrangère n'est déclarée dans la base) :
chauffeur.id_tracteur     -> tracteur.id
intervention.id_chauffeur -> chauffeur.id
intervention.id_tracteur  -> tracteur.id
```

### 3.3 Choix de conception à justifier

- Où est enregistré le couple chauffeur et tracteur pour une journée ?
  Réponse : dans la table `intervention` (colonnes `id_chauffeur`, `id_tracteur`, `date_debut`).
- Comment est modélisée la panne (période avec date de début et date de fin) ?
  Réponse : non modélisée (aucune table des pannes).
- Où est stocké le montant de recette minimum par tracteur ?
  Réponse : non enregistré dans la version actuelle de la base.
- Où sont stockés les pourcentages de salaire (6 % et 20 %) ?
  Réponse : non enregistrés dans la version actuelle de la base.

### 3.4 Script de création et données de test

Fichiers du dépôt : `database/tracteur.php` (script) et `database/tracteur.sqlite` (base). Il n'y a pas de dossier `sql/`.

```php
<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/tracteur.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('DROP TABLE IF EXISTS chauffeur');
$pdo->exec('CREATE TABLE chauffeur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL
)');



$pdo->exec('DROP TABLE IF EXISTS tracteur');
$pdo->exec('CREATE TABLE tracteur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    numero INTEGER
)');



$st = $pdo->prepare('INSERT INTO chauffeur (id,id_tracteur , nom , prenom ) VALUES (?,?,?,?)');
foreach ([
    [12, 50000 ,'Andry', 'andryNekena'],
    [1, 52000 ,'Daniel', 'Dani'],
    [2, 4600 ,'Gule', 'Paul']
] as $row) { $st->execute($row); }
echo "Base créée : database/chauffeur.sqlite\n";

$st = $pdo->prepare('INSERT INTO tracteur(numero) VALUES (?)');
foreach ([
    ['0344'],
    ['0341'],
    ['0345']
] as $row) { $st->execute($row); }
echo "Base créée : database/tracteur.sqlite\n";



$pdo->exec('DROP TABLE IF EXISTS intervention');
$pdo->exec('CREATE TABLE intervention (
    id_chauffeur INTEGER,
    id_tracteur INTEGER,
    parcelle TEXT NOT NULL,
    hectare INTEGER,
    date_debut DATE,
    date_fin DATE,
    recette INTEGER,
    gasoille INTEGER
)');
$st = $pdo->prepare('INSERT INTO intervention (id_chauffeur, id_tracteur, parcelle , hectare , date_debut , date_fin , recette , gasoille) VALUES (?,?,?,?,?,?,?,?)');
foreach ([
    ['1', '12', 'besarety' , 60 , '2026-12-20', '2026-12-27' , 677777 , 40000],
    ['2', '1', 'andoharanofotsy' , 6 , '2026-11-20', '2026-12-27' , 678777 , 48000],
    ['3', '2', 'analakely' , 65 , '2026-09-20', '2026-12-27' , 677977 , 40000],
    ['3', '12', 'malaza' , 30 , '2026-16-20', '2026-12-27' , 677577 ,740000],
    ['2', '2', 'ambatolampy' , 20 , '2026-08-20', '2026-12-27' , 678777 , 48000],
    ['1', '12', 'analamahintsy' , 60 , '2026-12-20', '2026-12-27' , 677777 , 40000],
    ['2', '1', 'betongolo' , 70, '2026-11-30', '2026-12-27' , 67779 , 9000],
    ['3', '2', 'tanjombato' , 65 , '2026-09-20', '2026-12-27' , 67977 , 90000],
    ['3', '12', 'fasika' , 20 , '2026-07-20', '2026-12-27' , 977577 ,740000],
    ['2', '2', 'by pass' , 30 , '2026-08-20', '2026-12-27' , 978777 , 78000]
] as $row) { $st->execute($row); }

echo "Base créée : database/intevention.sqlite\n";
```

Jeu de données (contenu de `tracteur.sqlite`) : 3 tracteurs, 3 chauffeurs, 10 interventions, 7 dates de début différentes (de juillet à décembre 2026, dont une invalide).

Anomalies constatées dans les données :

- L'insertion des chauffeurs place les valeurs dans `(id, id_tracteur, nom, prenom)` : on obtient les id 12, 1, 2 et des `id_tracteur` 50000, 52000, 4600.
- Des interventions utilisent le tracteur 12 et le chauffeur 3, qui n'existent pas.
- La date `2026-16-20` est invalide (mois 16).

---

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

> Les trois requêtes ci-dessous ont été proposées par l'IA (voir section 9) et exécutées sur `tracteur.sqlite`. Elles ne sont pas encore intégrées au code du projet, qui fait seulement `SELECT * FROM intervention`.

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```sql
SELECT i.date_debut AS jour, t.numero AS tracteur, i.id_tracteur,
       c.nom AS chauffeur, i.id_chauffeur, i.parcelle,
       i.hectare, i.recette, i.gasoille
FROM intervention i
LEFT JOIN tracteur t  ON t.id = i.id_tracteur
LEFT JOIN chauffeur c ON c.id = i.id_chauffeur
ORDER BY i.date_debut, i.id_tracteur;
```

Résultat obtenu (`?` = tracteur ou chauffeur absent de sa table) :

```text
jour | numéro | id_tracteur | chauffeur | id_chauffeur | parcelle | hectare | recette | gasoil
2026-07-20 | ? | 12 | ? | 3 | fasika | 20 | 977577 | 740000
2026-08-20 | 341 | 2 | Gule | 2 | ambatolampy | 20 | 678777 | 48000
2026-08-20 | 341 | 2 | Gule | 2 | by pass | 30 | 978777 | 78000
2026-09-20 | 341 | 2 | ? | 3 | analakely | 65 | 677977 | 40000
2026-09-20 | 341 | 2 | ? | 3 | tanjombato | 65 | 67977 | 90000
2026-11-20 | 344 | 1 | Gule | 2 | andoharanofotsy | 6 | 678777 | 48000
2026-11-30 | 344 | 1 | Gule | 2 | betongolo | 70 | 67779 | 9000
2026-12-20 | ? | 12 | Daniel | 1 | besarety | 60 | 677777 | 40000
2026-12-20 | ? | 12 | Daniel | 1 | analamahintsy | 60 | 677777 | 40000
2026-16-20 | ? | 12 | ? | 3 | malaza | 30 | 677577 | 740000
```

Difficultés rencontrées : références vers des tracteurs et chauffeurs inexistants (d'où les `LEFT JOIN`) et une date invalide.

### Demande 2 – Total du bénéfice par tracteur

```sql
SELECT id_tracteur, SUM(recette - gasoille) AS benefice
FROM intervention
GROUP BY id_tracteur
ORDER BY id_tracteur;
```

Résultat obtenu :

```text
id_tracteur | bénéfice
1 | 689556
2 | 2147508
12 | 1450708
```

Vérification manuelle d'au moins un total (calcul à la main) :
tracteur d'id 1 = (678777 − 48000) + (67779 − 9000) = 630777 + 58779 = **689556**, identique au résultat de la requête.

### Demande 3 – Total du bénéfice par jour

```sql
SELECT date_debut AS jour, SUM(recette - gasoille) AS benefice
FROM intervention
GROUP BY date_debut
ORDER BY date_debut;
```

Résultat obtenu :

```text
jour | bénéfice
2026-07-20 | 237577
2026-08-20 | 1531554
2026-09-20 | 615954
2026-11-20 | 630777
2026-11-30 | 58779
2026-12-20 | 1275554
2026-16-20 | -62423
```

---

## 5. Étape 3 – Pannes et disponibilité

### Demande 4 – Tracteurs disponibles à une date donnée

Dates testées (au moins une date avec panne, une date sans panne, une date en limite de période) :

Non réalisé : la base ne contient pas de table des pannes, aucun test n'a été fait.

| Date testée | Tracteurs attendus | Tracteurs obtenus | Conforme |
|---|---|---|---|
| | | | |
| | | | |
| | | | |

```sql

```

---

## 6. Étape 4 – Salaire des chauffeurs

### Demande 5 – Salaire journalier de chaque chauffeur

Règle demandée : 20 % si recette journalière ≥ recette minimum, 6 % sinon.

Non réalisé : ni la recette minimum ni les pourcentages ne sont enregistrés, et le projet ne calcule aucun salaire.

```sql

```

Résultat obtenu :

```text

```

### Modification des pourcentages

Méthode choisie pour conserver les anciens salaires corrects (historique, date d'effet, autre) :

Schéma de la table des pourcentages :

```sql

```

Test réalisé (avant et après modification) :

| Chauffeur | Jour | Salaire avant modification | Salaire après modification | Identique pour les anciens jours |
|---|---|---|---|---|
| | | | | |
| | | | | |

---

## 7. Étape 5 – Application web (PHP Flight MVC)

### 7.1 Structure du projet

| Élément | Fichier ou dossier |
|---|---|
| Fichier de routes | `app/config/routes.php` |
| Contrôleurs | `app/Controllers/AuthController.php`, `app/Controllers/TracteurController.php` |
| Modèles ou accès base de données | `app/Models/TracteurModel.php`, `app/Models/UserModel.php` |
| Vues | `app/views/login.php`, `liste.php`, `intervention.php` |
| Configuration de la base | `app/config/config.php`, `public/index.php` |
| Protection des pages | `app/Middlewares/AuthMiddleware.php` |

### 7.2 Pages réalisées

| Page | Route | Contrôleur et méthode | Réalisée (oui, non, partielle) | Responsable |
|---|---|---|---|---|
| Saisie d'une intervention | `GET /intervention` | `TracteurController::intervention` | partielle (formulaire sans enregistrement) | E2 |
| Liste par jour avec filtre sur la date | `GET /` | `TracteurController::liste` | partielle (sans filtre ni regroupement par jour) | E2 |
| Salaire journalier et modification des pourcentages | – | – | non | |

### 7.3 Captures d'écran

Aucune capture pour le moment (le dossier `captures/` n'existe pas encore).

### 7.4 Fonctionnalités non terminées ou limites connues

- La page `/login` renvoie une erreur 500 : `login.php` inclut `layout.php`, qui n'existe pas. L'envoi du formulaire (`admin`) fonctionne, mais la page ne s'affiche pas.
- Le formulaire de saisie envoie en `GET` vers `/login` : aucune intervention n'est enregistrée.
- Liste : colonne « Jour » vide, « Bénéfice par jour » toujours à 0, identifiants affichés au lieu des noms et numéros, texte de débogage `misy` en haut de page.
- La feuille de style `public/styles.css` est absente.
- Les identifiants de connexion sont écrits en dur dans `UserModel.php`.

---

## 8. Bonus (si le temps le permet)

### Interventions les plus rentables par jour

Non réalisé.

### Taux de pannes par mois (en pourcentage, 22 jours de travail par mois)

Non réalisé.

---

## 9. Usage de l'IA

Lister **chaque** prompt utilisé (assistant IA, moteur de recherche, forum), sans en omettre.

| N° | Heure | Étudiant | Outil | Prompt envoyé (copie intégrale) | Utilisation de la réponse (reprise telle quelle, adaptée, rejetée) |
|---|---|---|---|---|---|
| 1 | | | Claude (Anthropic) | « lire le fichier .zip et A partir de mon fichier  .zip remplir moi le fichier .md a partir de ce zip et rend moi après le fichier .md deja remplir » | Journal rempli à partir du zip et du dépôt Git ; requêtes des demandes 1 à 3 proposées par l'IA. |
| 2 | | | | | |
| 3 | | | | | |

### Exemple de réponse de l'IA corrigée ou rejetée

Décrire un cas où la réponse proposée était fausse ou inadaptée, et la correction apportée :

---

## 10. Bilan

### Fonctionnalités opérationnelles

- Base SQLite créée avec les tables `tracteur`, `chauffeur`, `intervention` et des données de test.
- Traitement de la connexion et protection des pages par middleware.
- Affichage de la liste des interventions avec le bénéfice de chaque ligne.

### Points bloquants restants

- `layout.php` manquant (page de connexion en erreur).
- Saisie non enregistrée, pas de filtre par date.
- Pannes, disponibilité, salaires et pourcentages non réalisés.

### Apprentissages principaux (3 lignes maximum par étudiant)

- Étudiant 1 :
- Étudiant 2 :

### Déclaration

Nous déclarons que chaque membre du binôme peut expliquer l'ensemble du code et des requêtes rendus.

Signatures (noms) : 
