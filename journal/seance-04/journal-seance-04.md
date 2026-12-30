# Journal de la séance 4 : MVC fait maison

| | |
| --- | --- |
| **Numéro ETU** | ETU003657 |
| **Nom et prénom** | RAHERIMANDIMBY Ny Voary Tolojanahary |
| **Date** | 29/12/26 & 30/12/26 |
| **Durée réelle** | |
| **Dépôt public** | <https://github.com/NyVoary/harmonisation-des-competences-m1.git> |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | 319c45a |
| **Système et version de PHP** | Windows, PHP 8.5.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| --- | --- | --- | --- | --- |
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| --- | --- | --- | --- | --- |
| 15:57 | 1 | Copie des extraits de code dans Database.php et dans Equipement.php. | Type de retour tableau associatif. | Boucle foreach. |
| 16:48 | 2 | Remplissage des deux trous de app/autoload.php et det public/index/php. Script d'essaie et test. | init.php plantait parce qu'il chargeait encore src/config.php. | charger config/config.php et le chargeur, puis utiliser Database::connexion(). |
| 17:05 | 3 | Ecriture des classes Request, Controller, Router. Modèle Pret.php et les 3 controllers. | | |
| 10:35 | 4 | Création de modeles.php avec une base temporaire. Création de la base avec schema.sql. Ecriture de la fonction verifier(). Ajoute des vérifications sur Equipement et Pret. Ajout de deconnexion(). Test de modeles.php. | Ne pas toucher à la vraie base. Fichier temporaire restait ouvert sous Windows. | Définir DB_FILE avant la config, avec un if(!defined(...)) dans config.php. Libérer $pdo et appeler Database::deconnexion(). |
| 11:42 | 5 | Modification de Pret::valider() pour ajouter une nouvelle condition. Nouvelle test dans modeles.php pour tester la nouvelle condition implémentée. | | |
| 13:03 | 6 | Ecire la fonction dans Controller.php. Ecrire api() dans EquipementController.php. Ajout de la route. Test avec curl. | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` signifie que la méthode ou l'attribut est même pour tous les objets de la classe et n'a pas de dépendances avec les objets crées.
> Réponse : La connexion est conservée en statique parce qu'elle est la même pour tout le programme. Elle est créée au premier appel, puis réutilisée aux appels suivants.
> Réponse : self:: désigne la classe elle-même et ses éléments partagés (les static), et $this-> désigne l'objet courant et ses données.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction du chargeur quand il rencontre une classe inconnue.
> Réponse : La règle de recherche du fichier ne va pas trouver le fichier si les deux noms ne se correspondent pas. Comme le fichier n'est pas trouvé, is_file est faux, rien n'est chargé, et PHP s'arrête avec une erreur du type « Class not found ».

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : `erreur()` est publique parce que le routeur n'est pas un contrôleur. Il doit pouvoir l'appeler pour répondre 404 ou 405.
> Réponse : En regroupant la validation dans le modèle, le contrôleur reste court et la règle n'est écrite qu'à un seul endroit.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Les parties de ce que les vues rendent dans le navigateur est impossible à tester parce qu'ils dépendent de la requête et de la réponse HTTP. C'est vrai aussi pour Request, Router et les contrôleurs, qui lisent $_SERVER, $_GET et $_POST, et qui redirigent avec header() et exit. Tes

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : 1 seul fichier : Pret::valider(). Plus tests/modeles.php pour les tests.
> Réponse : 1 seul aussi, donc même effort mais code moins lisible.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
| --- | --- | --- |
| Nombre de vérifications écrites et nombre réussies | 16 | Oui |
| `grep -rn "Database" app/Controllers app/Views` | - | Oui |
| `grep -rnE "echo | <html | <div" app/Models` | - | Oui |
| `grep -rnE "\$_GET | \$_POST" app/Models app/Views` | - | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | Oui | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : $durree = (strtotime($date_retour) - strtotime($date_sortie)) / (60 * 60 * 24);
        if ($durree > 14) {
            $erreurs[] = 'La durée maximale de prêt est de 14 jours.';
        }
dans Pret.php
- **Même modification dans la séance 2 : fichiers concernés** : 1 seule aussi formulaire.php
- **Conclusion sur la séparation des responsabilités** : Le nombre de fichiers ne change pas. Ce qui change, c'est que la règle est isolée dans le modèle.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt (durée, résultat)** :
    public static function decompte(): array
    {
        $stmt = Database::connexion()->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat');
        return $stmt->fetchAll();
    }
- **Prompt envoyé** : Comment on fait pour renvoyer un tableau associatif et non un tableau?
- **Réponse retenue (résumé)** : Soit avec un mode de PDO (FETCH_KEY_PAIR) soit avec une boucle foreach.
- **Réponse rejetée ou modifiée, avec la raison** : -
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : Avec un mode de PDO, pour une requêtre à deux colonnes, la première devinet la clé et la seconde la valeur.

### Échange n° 2

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Copie des fonctions de helpers.php vers Controller.php :*

<?php
namespace App\Core;

class Controller
{
    public function __construct(){}

    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void {
        extract($donnees);
        ob_start();
        require RACINE . 'app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();
        require RACINE . 'app/Views/layout.php';
    }

    protected function rediriger(string $chemin, int $code = 302): void {
        header('Location: ' . url($chemin), true, $code);
        exit;
    }

    public function erreur(int $code, string $message): void {
        http_response_code($code);
        vue('erreur', ['message' => $message], 'Erreur');
        exit;
    }
}
- **Prompt envoyé** : Comment on doit faire pour migrer les fonctions de helpers vers le Controller. J'ai essayé de recopier mais je sais qu'il reste encore des choses à corriher. Est-ce que tu peux me dire où est-ce que c'est incorrect et pourquoi?
- **Réponse retenue (résumé)** : Il faut la forme raccourcie : public function __construct(protected Request $requete) {} pour le constructeur.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 3

- **Partie / niveau** : partie 4, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : J'ai écrit modeles.php mais je ne suis pas encore à l'aise avec les cas à tester.
- **Prompt envoyé** : On est à la partie 4 où je dois écrire des fonctions pour faire des vérifications de comportements. Je suis bloquée, est-ce que tu peux me dire ce qui est déjà bien et ce qui est vraiment à corriger et comment le corriger?
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : Test de php tests/modeles.php.
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 4

- **Partie / niveau** : partie 6, niveau 3
- **Essai seul avant le prompt (durée, résultat)** : J'ai fait la singature de la fonction json() dans core/Controller.php mais j'ai besoin d'aide pour la suite.
- **Prompt envoyé** : La signature de la fonction json() dont nous avons besoin pour le défi C de la partie 6 est déjà dans Controller.php. Mais est-ce que tu peux vérifier ce qui ne marche pas dedans et me donner des suggestions de corrections?
- **Réponse retenue (résumé)** : ajouter un paramètre array $donnees. Après l'en-tête, afficher json_encode($donnees, JSON_UNESCAPED_UNICODE) avec echo. Ajouter ; charset=utf-8 à la valeur de Content-Type. Ajouter un paramètre int $code = 200 et appeler http_response_code($code) avant l'en-tête.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C
- **Démarche suivie** : Ecrire json() dans Controller.php. Ecrire api() dans EquipementController. Ajouter la route. Tester avec curl.exe -i http://localhost:8000/api/equipements
- **Résultat** (captures dans `journal/seance-04/captures/`) : -
- **Limites constatées** : les erreurs 404 et 405 renvoient du HTML au lieu de JSON, par exemple avec curl.exe -i http://localhost:8000/api/inconnu.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> modèle : lit et écrit les données et applique les règles de gestion.
> vue : affiche des données déjà prêtes.
> controleur : reçoit la requête, appelle le modèle, choisit la vue et lui transmet les données.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Un modèle ne contient ni HTML, ni `$_GET` ou `$_POST`, ni redirection.
> Un contrôleur ou une vue ne contient aucune requête SQL et n'appelle pas `Database`.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique est appelé par PHP quand il rencontre une classe pas encore chargée. Il retire le préfixe `App\`, remplace les `\` du namespace par des `/`, ajoute `.php` et charge le fichier s'il existe.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Pour isoler un cas particuler de chaque cas possible de la fonction et le comportement attendu. Il ne dépend ni de HTTP ni de l'affichage. Il utilise aussi une base temporaire, donc il ne touche pas aux vraies données.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode `static` est une méthode identique et partagée par tous les objets de la classe mais une méthode d'instance est une méthode de l'objet directement.

**6. Deux limites de ce MVC fait maison**

> L'api renvoie du HTML pour les adresses qui n'existent pas.
> Les routeurs et les controlleurs ne sont pas testés.

---

## 9. Bilan

- **Une notion maintenant claire** : tester pour vérifier.
- **Une notion encore floue** : adapter du code au projet.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : Router.php, ligne 27
- **Part du travail assistée par l'IA** (estimation en %) : environ 45%
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le router (Router)
  2. Le chargeur automatique
  3. Les méthodes json() et rediriger()
- **Question à poser en début de séance 5** : comment une bibliothèque sait-elle où trouver ses classes, sans que j'écrive un chargeur ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
