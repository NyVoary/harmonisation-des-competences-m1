# Séance 5 : Flight PHP

**Cours** : Harmonisation des compétences, Master 1 · **Durée** : 1 h 30 (cœur) + 1 h (extension) · **Fil rouge** : application de prêt de matériel

**Prérequis** : application de la séance 4 terminée (MVC maison, tests), tag `seance-04` poussé, Composer installé (`composer --version` fonctionne).

---

## 1. Objectifs

À la fin de la séance, vous savez :

- installer une dépendance PHP avec Composer et lire `composer.json` et `composer.lock` ;
- remplacer le chargeur automatique maison par celui de Composer (norme PSR-4) ;
- déclarer des routes avec Flight, avec paramètres et contraintes ;
- lire la requête et produire la réponse avec les objets de Flight ;
- comparer les fonctions prises en charge par un micro-framework avec le code écrit à la séance 4 ;
- lire le code source d'une bibliothèque pour comprendre un comportement inattendu.

**Livrables** : application migrée vers Flight dans `seance-05/`, `composer.json` et `composer.lock`, journal `journal-seance-05.md` rempli, tag `seance-05`.

---

## 2. Règles de travail

Dépôt, dossiers, journal et IA fonctionnent comme aux séances précédentes :

| Dossier | Contenu |
|---|---|
| `journal/seance-05/` | Journal Markdown de la séance et captures d'écran |
| `seance-05/` | Sources du projet pour la séance |

### IA : autorisée, encadrée, journalisée

Règle d'or : **10 minutes d'essai seul avant le premier prompt.**

| Niveau | Usage autorisé | Usage interdit |
|---|---|---|
| 1 (guidé) | Expliquer une fonction, une instruction, un message d'erreur | Demander le fichier complet |
| 2 (semi-guidé) | Relire votre code, expliquer la documentation | Générer la partie entière |
| 3 (défi) | Comparer des approches, générer un brouillon | Coller sans lire ni justifier |

Chaque échange est noté dans le **journal IA**. Un code que vous ne pouvez pas expliquer ligne par ligne ne compte pas comme acquis.

---

## 3. Mise en place (10 min)

Depuis la racine de votre dépôt `m1-pret-materiel` :

1. Copiez `seance-04/` en `seance-05/`. Le dossier `seance-04/` ne change plus.
2. Dans `seance-05/`, initialisez Composer et installez Flight :

```bash
composer init --name="etu/pret-materiel" --no-interaction
composer require flightphp/core
```

3. Vérifiez la présence de `composer.json`, `composer.lock` et du dossier `vendor/`.
4. Dans `.gitignore`, ajoutez `vendor/`. Le dossier `vendor/` ne se versionne jamais : `composer.json` et `composer.lock` suffisent à le reconstruire avec `composer install`.
5. Copiez le journal dans `journal/seance-05/journal-seance-05.md` et renseignez votre **numéro ETU**.
6. Dans le journal, section 1, rappelez les trois éléments de code écrits à la main notés à la fin de la séance 4.

### Rappel : micro-framework

Flight fournit un routeur, des objets de requête et de réponse, un moteur de rendu simple et des points d'extension. Il ne fournit ni accès aux données, ni validation, ni structure de dossiers : vos modèles de la séance 4 restent valables.

---

# CŒUR DE SÉANCE (1 h 30)

## Partie 1 · Niveau 1, guidé : le chargeur de Composer (15 min)

### Rappel

Composer génère `vendor/autoload.php`. Ce fichier charge les bibliothèques installées et, si `composer.json` le déclare, les classes de votre propre code. La norme **PSR-4** associe un préfixe d'espace de noms à un dossier.

### À faire

Complétez la section `autoload` de `composer.json` pour associer l'espace de noms `App\` au dossier `app/`, puis régénérez le chargeur :

```json
{
    "autoload": {
        "___": {
            "___\\": "___/"
        }
    }
}
```

```bash
composer dump-autoload
```

Supprimez ensuite `app/autoload.php` et remplacez son inclusion par `require __DIR__ . '/../vendor/autoload.php';` dans `public/index.php`, `init.php` et `tests/modeles.php`. Lancez `php tests/modeles.php` : les tests doivent toujours passer.

**Questions pour le journal** : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?

---

## Partie 2 · Niveau 1, guidé : première route Flight (20 min)

### 2.1 Le point d'entrée

Complétez `public/index.php` :

```php
<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');

require RACINE . '/config/routes.php';

Flight::___();
```

### 2.2 Les premières routes

Dans `config/routes.php`, remplacez la table de la séance 4 par des déclarations Flight. Complétez les trous :

```php
<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:___', [EquipementController::class, 'detail']);
```

La syntaxe `@id:motif` nomme le paramètre et lui impose une expression régulière.

### 2.3 Lire la requête

Dans `EquipementController::liste()`, lisez le paramètre de recherche avec l'objet de requête de Flight :

```php
$recherche = trim((string) (Flight::request()->___->q ?? ''));
```

### À faire

1. Supprimer `app/Core/Router.php`, `app/Core/Request.php` et la classe de base `Controller` quand toutes les routes fonctionnent.
2. Transformer les contrôleurs en classes simples (sans héritage) qui appellent des fonctions d'aide.
3. Tester `/`, `/equipements`, `/equipements/2`, `/equipements/abc`.

**Questions pour le journal** : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.

---

## Partie 3 · Niveau 2, semi-guidé : migrer les contrôleurs et les vues (45 min)

### Cahier des charges

| Élément | Consigne |
|---|---|
| Routes | Les six routes de la séance 4, avec contrainte numérique sur les identifiants |
| Données du formulaire | Lues avec l'objet de requête de Flight (propriétés `query` et `data`) |
| Vues | Rendues avec `Flight::render()` : la vue de contenu est stockée dans une variable, puis insérée dans `layout.php` |
| `afficher($gabarit, $donnees, $titre)` | Fonction d'aide qui réalise les deux rendus |
| `erreur($code, $message)` | Fonction d'aide qui fixe le code HTTP, affiche la page d'erreur dans la mise en page et arrête le traitement |
| Page introuvable | Gérée avec `Flight::map('notFound', ...)` |
| Redirection | `Flight::redirect()` après un enregistrement ou un retour |
| Modèles | Aucun changement : `Equipement`, `Pret`, `Database` restent ceux de la séance 4 |
| Tests | `tests/modeles.php` passe toujours |

### Exigences

1. Les mêmes adresses qu'à la séance 4.
2. Les mêmes codes de réponse pour les erreurs. Pour une redirection, notez le code HTTP observé et comparez avec la séance 4.
3. Une méthode de contrôleur reçoit les paramètres d'URL sous forme de chaînes et les convertit elle-même.
4. Aucune lecture directe de `$_GET`, `$_POST` ou `$_SERVER` dans les contrôleurs.
5. La navigation signale la page active à partir du chemin demandé, obtenu par l'objet de requête.

### À faire

1. Migrer un contrôleur à la fois, en testant après chaque route.
2. Remplir le tableau de comparaison du journal (partie 4).

---

# EXTENSION (1 h)

## Partie 4 · Niveau 2 : tableau de comparaison (15 min)

Complétez dans le journal :

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | | | |
| Correspondance des routes | | | |
| Paramètres d'URL | | | |
| Lecture de GET et POST | | | |
| Rendu des vues | | | |
| Réponses 404 et 405 | | | |
| Redirection | | | |
| Chargement des classes | | | |

Ajoutez une conclusion : fonctions prises en charge par le micro-framework, et éléments restant à votre charge (modèles, validation, gabarits, règles de gestion).

---

## Partie 5 · Niveau 2 : lire le code d'une bibliothèque (20 min)

### Expérience : un comportement inattendu

1. Ouvrez `vendor/flightphp/core/flight/net/Router.php` et `Route.php`.
2. Identifiez comment Flight transforme `@id:[0-9]+` en expression régulière.
3. Testez par `curl -i` : `GET /prets/3/retour` (route déclarée en POST seulement). Notez le code de réponse. Retrouvez dans le code source l'endroit où Flight décide de ce code.
4. Testez une redirection : quel code HTTP Flight emploie-t-il par défaut ? Retrouvez-le dans le code source de `Response` ou de `Engine`.

**Questions pour le journal** : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?

---

## Partie 6 · Niveau 3, défis (25 min, un au choix)

| Défi | Consigne |
|---|---|
| A. API JSON | Ajouter `GET /api/equipements` et `GET /api/equipements/@id` qui renvoient du JSON (`Flight::json`), avec le code 404 et un message JSON pour un identifiant inconnu |
| B. Groupe de routes et filtre | Regrouper les routes `/prets/...` avec `Flight::group` et ajouter un filtre qui journalise chaque requête dans `data/acces.log` |
| C. Page d'erreur générale | Gérer les exceptions non attrapées avec `Flight::map('error', ...)` : page d'erreur 500 sans détail technique, détail dans un journal |
| D. Conteneur d'injection | Fournir les dépendances des contrôleurs par le conteneur de Flight (`Flight::registerContainerHandler` ou équivalent documenté) |

IA autorisée pour brouillonner, à condition de justifier chaque choix dans le journal.

---

## 4. Auto-évaluation (5 min, sans IA)

Répondez par écrit dans le journal, de mémoire :

1. Décrivez l'apport de Composer à un projet PHP.
2. Pourquoi ne versionne-t-on pas `vendor/` mais on versionne `composer.lock` ?
3. Comment Flight associe-t-il une route à une méthode de contrôleur ?
4. Quel comportement de Flight a différé de votre routeur de la séance 4 ?
5. Citez deux éléments que Flight ne fournit pas et que votre application doit toujours écrire.
6. Citez une raison d'utiliser un micro-framework et une raison de s'en passer.

---

## 5. Critères de validation

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Chargement des classes par Composer (PSR-4), plus de chargeur maison
- [ ] Les six routes fonctionnent avec Flight
- [ ] Aucun accès direct à `$_GET`, `$_POST`, `$_SERVER` dans les contrôleurs
- [ ] Modèles de la séance 4 inchangés, tests réussis
- [ ] Tableau de comparaison complété
- [ ] Expérience de la partie 5 décrite dans le journal
- [ ] Journal rempli : étapes, journal IA, erreurs, tests, auto-évaluation
- [x] Journal poussé dans `journal/seance-05/` du dépôt public, numéro ETU renseigné
- [ ] Tag `seance-05` créé et poussé

---

## Rendu : le tag de séance

En fin de séance, une fois tous les commits poussés :

```bash
git tag -a seance-05 -m "Rendu séance 5"
git push origin seance-05
```

Vérifiez sur GitHub (page *Tags*) que `seance-05` apparaît.

---

## 6. Avant la séance 6

- Installez Docker Desktop (Windows, macOS) ou Docker Engine (Linux) en suivant la documentation officielle (docs.docker.com). Vérifiez dans un terminal : `docker --version` puis `docker run hello-world`.
- Si l'installation pose problème, notez le message d'erreur exact, le système et sa version dans le journal : la séance 6 commence par ces constats.
