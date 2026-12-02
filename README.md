# V1

# Library – Catalogue de livres (PHP / SQLite)

Application web qui présente un catalogue de livres et leurs auteurs.
Ce projet s'inscrit dans un **fil rouge** : un même site que l'on fait évoluer au fil des exercices. Le site était déjà fonctionnel au départ, mais sa structure de fichiers était mal organisée. Cette étape consistait à **implémenter l'architecture MVC**, sans changer ses fonctionnalités, pour le rendre plus lisible et plus facile à faire évoluer.

---

## Note d'intention

### Objectif

Le projet de départ fonctionnait, mais il reposait sur des pages indépendantes (une page pour la liste, une pour un livre, une pour un auteur, une pour la suppression) dont l'organisation n'était pas adaptée.

Mon travail a consisté à ajouter les fichiers nécessaires à l'architecture MVC et à supprimer les anciennes pages devenues inutiles. Ma proposition est de **séparer les responsabilités** :

- les **models** parlent à la base de données ;
- les **controllers** vérifient les paramètres, appellent les models et préparent les données ;
- les **templates** affichent uniquement le HTML ;
- un **point d'entrée unique** (`index.php`) décide quel controller appeler.

### Proposition de modélisation

La base de données SQLite contient deux tables reliées par une clé étrangère.

**`authors`**

| Champ       | Type                | Rôle                    |
| ----------- | ------------------- | ----------------------- |
| `id`        | INTEGER, clé primaire | Identifiant de l'auteur |
| `name`      | varchar(255)        | Nom de l'auteur         |
| `biography` | text                | Biographie              |

**`books`**

| Champ         | Type                | Rôle                                 |
| ------------- | ------------------- | ------------------------------------ |
| `id`          | INTEGER, clé primaire | Identifiant du livre                 |
| `title`       | varchar(255)        | Titre                                |
| `subtitle`    | varchar(255)        | Sous-titre                           |
| `author_id`   | integer, clé étrangère | Référence vers `authors.id`          |
| `published`   | date                | Date de publication                  |
| `publisher`   | varchar(255)        | Éditeur                              |
| `pages`       | integer             | Nombre de pages                      |
| `description` | text                | Résumé                               |
| `website`     | varchar(255)        | Lien vers le site du livre           |

**Relation** : un auteur peut avoir écrit plusieurs livres, et chaque livre est rattaché à un seul auteur (relation un-à-plusieurs). Un index est posé sur `books.author_id` pour accélérer la récupération des livres d'un auteur.

**Limite connue et évolution possible** : certains livres ont plusieurs auteurs (par exemple *Pro Git*). Dans cette version, ils sont enregistrés comme une seule ligne dans `authors` (« Scott Chacon and Ben Straub »). Une évolution propre serait une table de liaison `book_author` (relation plusieurs-à-plusieurs).

---

## Nouvelle structure du code

```
/
│   .gitignore
│   composer.json
│   database.sqlite
│   index.php
│   README.md
│   
├───assets
│   ├───css
│   │       style.css
│   │       style.css.map
│   │       style.scss
│   │       
│   ├───img
│   │       open-book.svg
│   │       
│   ├───js
│   │       scripts.js
│   │       
│   └───sql
│           database.sqlite
│           library.sql
│           
├───config
│       config.php
│       
├───src
│   ├───Controllers
│   │       AuthorController.php
│   │       BookController.php
│   │       
│   ├───Database
│   │       Database.php
│   │       
│   ├───Models
│   │       AuthorModel.php
│   │       BookModel.php
│   │       
│   ├───templates
│   │   │   default.php
│   │   │   
│   │   ├───authors
│   │   │       show.php
│   │   │       
│   │   └───books
│   │           index.php
│   │           show.php
│   │           
│   └───utils
│           ViewUtils.php
│           
└───vendor
    │   autoload.php
    │   
    └───composer
            autoload_classmap.php
            autoload_namespaces.php
            autoload_psr4.php
            autoload_real.php
            autoload_static.php
            ClassLoader.php
            LICENSE
```

### Fonctionnement

1. Toutes les requêtes passent par `index.php`.
2. `index.php` charge la configuration, la connexion à la base, les models et les controllers, puis lit le paramètre `page` de l'URL.
3. Un `match` appelle le controller correspondant :

| URL                    | Controller         | Résultat                                  |
| ---------------------- | ------------------ | ----------------------------------------- |
| `index.php`            | `listBookCtrl()`   | Liste de tous les livres                  |
| `?page=book&id=3`      | `showBookCtrl()`   | Détail d'un livre                         |
| `?page=author&id=2`    | `showAuthorCtrl()` | Page d'un auteur et de ses livres         |
| `?page=delete` (POST)  | `deleteBookCtrl()` | Suppression d'un livre puis redirection   |

4. Le controller vérifie les paramètres, appelle le model, prépare `$title` et `$heading`, puis inclut le template.
5. Le template affiche les données dans le HTML.

### Sécurité et qualité

- **Requêtes préparées** (PDO) pour éviter les injections SQL.
- **Validation des identifiants** reçus dans l'URL (`ctype_digit`) avant toute requête.
- **Échappement de l'affichage** avec `htmlspecialchars` dans les templates.
- **Suppression en POST** avec **confirmation** via SweetAlert2.
- **Erreur 404** si un livre ou un auteur n'existe pas.
- Fonctions **documentées** avec des commentaires PHPDoc.

---

## Fonctionnalités

Les fonctionnalités du site de départ sont conservées avec la nouvelle structure :

- Afficher le catalogue des livres, triés par titre.
- Consulter la fiche détaillée d'un livre (sous-titre, description, éditeur, date, pages, site).
- Consulter la page d'un auteur avec sa biographie et la liste de ses ouvrages.
- Supprimer un livre après confirmation.

---

## Installation

1. Cloner le dépôt et se placer dans le dossier du projet.
2. Vérifier que l'extension PHP `pdo_sqlite` est activée.
3. La base se trouve dans `assets/sql/database.sqlite`. Elle peut être recréée avec le script `library.sql`.
4. Lancer un serveur local depuis la racine du projet :

```bash
php -S localhost:8000
```

5. Ouvrir `http://localhost:8000/index.php`.

---

## Historique du développement

La restructuration a été réalisée sur la branche `refactor/mvc`, en ajoutant les nouveaux fichiers MVC et en retirant les anciens, par étapes :

1. **Mise en place de la structure** : création des models et controllers pour les auteurs et les livres, puis des templates (header, footer, auteurs, livres).
2. **Récupération des données** : fonctions de lecture (`getAuthor`, `getAuthorsBooks`, `getBook`, `getAllBooks`) et correction des paramètres des requêtes.
3. **Gestion des erreurs et de la validation** : vérification des identifiants, messages d'erreur, ajout de la suppression d'un livre (`getDeleteBook`).
4. **Routage** : initialisation de `index.php` avec la connexion à la base et les imports des controllers, puis réécriture du routage pour plus de lisibilité.
5. **Nettoyage** : suppression des anciennes pages devenues inutiles, harmonisation des chemins de fichiers et des noms de variables.
6. **Documentation** : clarification des commentaires dans les models et les controllers.

---
---

# V2

Application web qui présente un catalogue de livres et leurs auteurs.
Cette version professionnalise l'organisation du projet : migration complète vers l'orienté objet, namespaces, chargement automatique des classes (autoload PSR-4) et gestion du projet avec Composer. Les fonctionnalités du site ne changent pas.

---

## Note d'intention

### Situation de départ

Le projet grossissait et son organisation montrait ses limites :

- chaque fichier devait être chargé à la main avec un `require`, ce qui devenait fastidieux à maintenir et sujet aux oublis ;
- une partie du code reposait sur des fonctions, ce qui rendait la structure moins homogène ;
- l'organisation du dépôt reposait sur des conventions implicites : un nouveau développeur aurait eu besoin de nombreuses explications pour s'y retrouver.

### Freins identifiés à la scalabilité et à la standardisation

| Frein | Conséquence | Solution mise en place |
| --- | --- | --- |
| Chargement manuel des fichiers (`require` partout) | Maintenance lourde, risque d'oubli ou d'erreur de chemin à chaque nouvelle classe | Autoload PSR-4 généré par Composer |
| Code procédural mêlé au code objet | Structure hétérogène, responsabilités moins claires | Migration de l'ensemble du code en orienté objet (classes pour les controllers, les models et la base de données) |
| Absence de namespaces | Risque de collision de noms, lien flou entre une classe et son emplacement | Namespaces `Library\...` alignés sur l'arborescence |
| Aucune gestion de dépendances | Pas de fichier décrivant le projet, difficile à installer ailleurs | `composer.json` et `composer.lock` |
| Conventions de nommage non définies | Code difficile à relire à plusieurs | Conventions PSR (voir plus bas) |

### Outils et conventions retenus

- **Composer** : gestionnaire de dépendances standard de l'écosystème PHP. Il décrit le projet dans `composer.json` et génère l'autoloader dans `vendor/`.
- **PSR-4** : standard d'autoload qui associe un préfixe de namespace à un dossier. Ici, `Library\` correspond au dossier `src/`. Une classe `Library\Controllers\BookController` se trouve donc dans `src/Controllers/BookController.php`.
- **Conventions de nommage (PSR-1 / PSR-12)** : une classe par fichier, nom du fichier identique à celui de la classe, classes en PascalCase, méthodes en camelCase, dossiers de classes avec une majuscule.
- **`.gitignore`** : le dossier `vendor/` n'est jamais versionné, il se recrée avec `composer install`. En revanche `composer.json` et `composer.lock` sont versionnés.

### Proposition de modélisation

La base de données SQLite contient deux tables reliées par une clé étrangère.

**`authors`**

| Champ       | Type                  | Rôle                    |
| ----------- | --------------------- | ----------------------- |
| `id`        | INTEGER, clé primaire | Identifiant de l'auteur |
| `name`      | varchar(255)          | Nom de l'auteur         |
| `biography` | text                  | Biographie              |

**`books`**

| Champ         | Type                   | Rôle                                 |
| ------------- | ---------------------- | ------------------------------------ |
| `id`          | INTEGER, clé primaire  | Identifiant du livre                 |
| `title`       | varchar(255)           | Titre                                |
| `subtitle`    | varchar(255)           | Sous-titre                           |
| `author_id`   | integer, clé étrangère | Référence vers `authors.id`          |
| `published`   | date                   | Date de publication                  |
| `publisher`   | varchar(255)           | Éditeur                              |
| `pages`       | integer                | Nombre de pages                      |
| `description` | text                   | Résumé                               |
| `website`     | varchar(255)           | Lien vers le site du livre           |

**Relation** : un auteur peut avoir écrit plusieurs livres, et chaque livre est rattaché à un seul auteur (relation un-à-plusieurs). Un index est posé sur `books.author_id` pour accélérer la récupération des livres d'un auteur.

**Limite connue et évolution possible** : certains livres ont plusieurs auteurs (par exemple *Pro Git*). Dans cette version, ils sont enregistrés comme une seule ligne dans `authors` (« Scott Chacon and Ben Straub »). Une évolution propre serait une table de liaison `book_author` (relation plusieurs-à-plusieurs).

---

## Structure du code

```
/
│   .gitignore
│   composer.json
│   composer.lock
│   database.sqlite
│   index.php
│   README.md
│
├───assets
│   ├───css
│   │       style.css
│   │       style.css.map
│   │       style.scss
│   │
│   ├───img
│   │       open-book.svg
│   │
│   ├───js
│   │       scripts.js
│   │
│   └───sql
│           database.sqlite
│           library.sql
│
├───config
│       config.php
│
├───src                      <- racine du namespace Library\
│   ├───Controllers          <- Library\Controllers
│   │       AuthorController.php
│   │       BookController.php
│   │
│   ├───Database             <- Library\Database
│   │       Database.php
│   │
│   ├───Models               <- Library\Models
│   │       AuthorModel.php
│   │       BookModel.php
│   │
│   ├───templates
│   │   │   default.php
│   │   │
│   │   ├───authors
│   │   │       show.php
│   │   │
│   │   └───books
│   │           index.php
│   │           show.php
│   │
│   └───utils                <- Library\utils
│           viewUtils.php
│
└───vendor                   <- généré par Composer (non versionné)
```

### Correspondance namespace / dossier (PSR-4)

| Namespace | Dossier |
| --- | --- |
| `Library\Controllers` | `src/Controllers/` |
| `Library\Models` | `src/Models/` |
| `Library\Database` | `src/Database/` |
| `Library\utils` | `src/utils/` (fonction `renderViews`, chargée à la main) |

Configuration dans `composer.json` :

```json
"autoload": {
    "psr-4": {
        "Library\\": "src/"
    }
}
```

> Les fonctions ne sont pas gérées par l'autoload PSR-4, qui ne charge que les classes. Le fichier `viewUtils.php`, qui contient `renderViews`, est donc chargé explicitement dans `index.php`.

### Fonctionnement

1. Toutes les requêtes passent par `index.php`.
2. `index.php` charge la configuration, le fichier des utilitaires de vue et l'autoloader de Composer (`vendor/autoload.php`). Il n'y a plus de `require` pour chaque classe.
3. `index.php` lit le paramètre `page` de l'URL et appelle la méthode du controller correspondant :

| URL                    | Controller        | Résultat                                  |
| ---------------------- | ----------------- | ----------------------------------------- |
| `index.php`            | `BookController::list()`   | Liste de tous les livres                  |
| `?page=book&id=3`      | `BookController::show()`   | Détail d'un livre                         |
| `?page=author&id=2`    | `AuthorController::show()` | Page d'un auteur et de ses livres         |
| `?page=delete` (POST)  | `BookController::delete()` | Suppression d'un livre puis redirection   |

4. Le controller vérifie les paramètres, appelle le model, prépare `$title` et `$heading`, puis demande l'affichage d'un template avec `renderViews`.
5. Le template affiche les données dans le HTML.
6. La classe `Database` fournit la connexion PDO unique (singleton) utilisée par les models.

### Sécurité et qualité

- **Requêtes préparées** (PDO) pour éviter les injections SQL.
- **Validation des identifiants** reçus dans l'URL (`ctype_digit`) avant toute requête.
- **Échappement de l'affichage** avec `htmlspecialchars` dans les templates.
- **Suppression en POST** avec **confirmation** via SweetAlert2.
- **Erreur 404** si un livre ou un auteur n'existe pas.
- Code **orienté objet** avec namespaces et classes **documentées** en PHPDoc.

---

## Fonctionnalités

Les fonctionnalités du site sont conservées avec la nouvelle organisation :

- Afficher le catalogue des livres, triés par titre.
- Consulter la fiche détaillée d'un livre (sous-titre, description, éditeur, date, pages, site).
- Consulter la page d'un auteur avec sa biographie et la liste de ses ouvrages.
- Supprimer un livre après confirmation.

---

## Installation

1. Cloner le dépôt et se placer dans le dossier du projet.
2. Vérifier que PHP est installé avec l'extension `pdo_sqlite` activée, et que **Composer** est installé.
3. Installer les dépendances et générer l'autoloader :

```bash
composer install
```

4. La base se trouve dans `assets/sql/database.sqlite`. Elle peut être recréée avec le script `library.sql`.
5. Lancer un serveur local depuis la racine du projet :

```bash
php -S localhost:8000
```

6. Ouvrir `http://localhost:8000/index.php`.

> Si vous ajoutez une classe ou changez la configuration d'autoload dans `composer.json`, régénérez l'autoloader avec `composer dump-autoload`.

---

## Ajouter une classe au projet

1. Créer le fichier dans le dossier qui correspond à son rôle (`src/Controllers`, `src/Models`, `src/Database`), avec le **même nom que la classe**.
2. Déclarer le namespace correspondant en haut du fichier, par exemple `namespace Library\Models;`.
3. Importer les classes utilisées avec `use`. Les classes natives de PHP (`PDO`, `PDOException`...) s'importent avec leur nom seul.
4. Aucun `require` à ajouter : l'autoloader s'en charge.

---

## Historique du développement

La V2 a été réalisée sur la branche `refactor/namespace` :

1. **Analyse** : relevé des freins à la scalabilité (chargement manuel, code non homogène, absence de namespaces et de gestion de dépendances).
2. **Composer** : initialisation du projet (`composer init`), ajout de `vendor/` au `.gitignore`.
3. **Autoload PSR-4** : déclaration de `Library\` vers `src/` dans `composer.json`, génération de l'autoloader.
4. **Réorganisation** : déplacement du code dans `src/` et renommage des dossiers de classes avec une majuscule (`Controllers`, `Models`, `Database`) pour respecter la correspondance avec les namespaces.
5. **Namespaces** : ajout d'un namespace à chaque classe et des `use` nécessaires, y compris pour les classes natives (`PDO`, `PDOException`).
6. **Nettoyage** : suppression des `require` de classes devenus inutiles dans `index.php`, adaptation des chemins vers les templates.
