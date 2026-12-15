# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | P-19/A |
| Date du TD |15 decembre 2026 |
| Dépôt Git (URL) | https://... |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/Mendrika-Ste/E-commerce |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 |RANDRIANIAINA |HARENA SAROBIDY |ETU004699|harenasarobidyrandrianiaina@gmail.com |Mosa-Be (harenasarobidyrandrianiaina@gmail.com) |
| 2 |ANDRIALALAINA |Mendrika Stephanie |ETU004731|mendrika.ste01@gmail.com|Mendrika-Ste(mendrika.ste01@gmail.com)|

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` |Harena|TD-ecommerce-FlightPHP.pdf|terminer|b266084|
| 1 | Table `categorie`, menu issu de la base |Mendrika|IA|termine| |
| 2 | Table `produit`, liste des produits d'une catégorie |Mendrika|IA|termine|9766db8|
| 3 | Fiche produit |Mendrika|IA|termine|8180b75|
| 4 | Backoffice : ajout et liste |Harena|IA|termine |81ceea9 |
| 5 | Backoffice : modification |Harena|IA|termine |81ceea9 |
| 6 | Backoffice : suppression, photos multiples |Harena|IA| |81ceea9 |
| 7 | CRUD catégorie, validations |Mendrika| | | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| *Exemple* 15/12/2026 | 08:30 | 09:10 | Prénom NOM | 1 | Création de `categorie`, fonction `liste_categories()`, menu en boucle | `sql/schema.sql`, `app/models/categorie.php`, `app/views/partials/header.php` | `a1b2c3d` | OK |
|15/12/2026 | | | | | | | | |
|15/12/2026 | | | | | | | | |
|15/12/2026 | | | | | | | | |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

>> Commits (hash courts)?Comment retrouver ces hash courts ?


Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :**  15/12/2026 15h00
- **Auteur :** Harena RANDRIANIAINA
- **Outil et modèle :**  ChatGPT
- **Étape concernée :** 0
- **Objectif visé :** Savoir le comment 

**Prompt envoyé :**

```text
composer require flightphp/core
bash: /usr/bin/composer : ne peut exécuter : le fichier requis n'a pas été trouvé
Pourquoi ? Et donne moi des solutions
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**
> sudo apt update sudo apt install php8.3-cli sudo update-alternatives --config php php -v composer --version et relancer


**Utilisation de la réponse :** `utilisée telle quelle` / `utilisée après modification` / `rejetée`

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** comment la réponse a été testée (exécution, test dans le navigateur, lecture du code)
- **Fichier(s) et commit concernés :**
- **Explication personnelle :** ce n'est pas un code mais une commande , mon composer n'a pas ete trouver due au manque de php8.3

### Prompt n° 2

- **Date et heure :**
- **Auteur :**  Mendrika ANDRIALALAINA
- **Outil et modèle :** ChatGPT 
- **Étape concernée :** 1 et 2
- **Objectif visé :** Savoir l'utilisation de SQLite

**Prompt envoyé :**

```text
Comment utiliser SQLite?Peut tu m'envoyer une verion .db,.sqlite,et .md de la transformation de ce fichier ? (le .md sert au comment inserer/entrer/selct/... dans SQLite terminale si ca existe)
```

**Réponse de l'IA (résumé) :**

> les 3 fichiers 
>  des explications (select ,insert ,... sont toujours les meme qu'en SQL)
> Affirmation et entrer de SQLite dans le terminal

**Utilisation de la réponse :** le db utilisee tel quelle

- **Modifications faites par l'étudiant et raison :** aucune car tout y est dans le .db  
- **Vérification :** test dans le terminal
- **Fichier(s) et commit concernés :** shop.db,schema.sql
- **Explication personnelle :** categorie (tout les categorie selon l'html du sujet),photo_produit(table pour les photos ayant une FK de produits pour facilite ),produits (information pour chaque produit)


### Prompt n° 3

- **Date et heure :** 15/12/2026
- **Auteur :** Harena RANDRIANIAINA
- **Outil et modèle :** ChatGPT
- **Étape concernée :** Configuration et utilisation de la base de données SQLite.
- **Objectif visé :** Comprendre comment utiliser SQLite dans le projet E-commerce pour stocker et gérer les produits et les catégories.

**Prompt envoyé :**

```text
Comment utiliser SQLite?
```

**Réponse de l'IA (résumé) :**

L'IA m'a expliqué que SQLite est un système de gestion de base de données qui stocke les données dans un fichier `.db`, sans nécessiter de serveur de base de données. Elle m'a montré comment :
- Créer et utiliser une base de données SQLite.
- Se connecter à SQLite avec PDO en PHP.
- Exécuter des requêtes SQL.
- Ajouter, modifier, afficher et supprimer des données.
- Gérer les relations entre les tables avec les clés étrangères.

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :** J'ai utilisé SQLite comme système de stockage pour mon projet E-commerce. J'ai configuré la connexion PDO dans `public/index.php` pour accéder à la base `data/shop.db`. J'ai également utilisé les modèles PHP pour effectuer les opérations sur les produits et les catégories.

- **Vérification :** J'ai vérifié la connexion à la base de données et le fonctionnement des opérations sur les produits. J'ai également vérifié la présence de la table `photo_produit` pour gérer les photos multiples.

- **Fichier(s) et commit concernés :**
  - `data/shop.db`
  - `sql/schema.sql`
  - `public/index.php`
  - `app/models/produit.php`
  - `app/models/categorie.php`

  Commit : à compléter avec le nom ou le hash du commit Git correspondant.

- **Explication personnelle :** SQLite permet de stocker les données directement dans un fichier. Dans mon projet, PHP utilise PDO pour se connecter à la base de données et effectuer les opérations nécessaires. Cela permet de gérer les produits, les catégories et les photos sans installer un serveur de base de données séparé.

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | | | | |
| 2 | | | | |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| | | | | | | |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| | | | |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | | |
| 1 | | |
| 2 | | |
| 3 | | |
| 4 | | |
| 5 | | |
| 6 | | |
| 7 | | |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées

