# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003657 |
| **Nom et prénom** | RAHERIMANDIMBY Ny Voary Tolojanahary |
| **Date** | 23/12/2026 & 29/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/NyVoary/harmonisation-des-competences-m1.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | a795b26 |
| **Système et version de PHP** | Windows, PHP 8.5.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☒ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. Le `require` de `inc/db.php` et l'appel à `connecter()` sont répétés dans chaque page.
2. Les badges d'état sont écrits en dur dans `liste.php`, `detail.php` et `accueil.php`.
3. Le SQL et la validation du formulaire sont mélangés au HTML dans les pages.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 20:37 | 1 | Copie des code de 1.1 puis teste dans navigateur. COpie de code de 1.2 et changement de index.php. Modification de config et index. | Faire en sorte que la connexion soit ouverte qu'une seule fois par requête. | Modifier db.php et config.php et appeler les deux dans index.php |
| 21:13 | 2 | 2.1 et 2.2 : completions des trous. 2.3 : suppression des codes 1.1 et ajout de nouveaux require. Ajout de 6 fonctions provisoires dans actions.php. Test dans navigateur. | | |
| 11:13 | 3 | Déplacer dans helpers la fonction e() qui était dans db.php. Ajout de classe_etat() dans helpers.php. Déplacer la fonction erreur() dans helpers.php.Copie des header.php et de footer.php dans layout.php. Page d'erreur dans erreur.php. Ecrire les fonctions dans actions.php. Migration des gabarits liste.php, detail.php et formulaire.php . Écriture de action_enregistrer() et action_retour(). Modification de init.php. Suppression de inc/. Test des six routes. |  |  |
| 14:14 | 4 | Test des 9 requêtes dans le navigateur sauf pour curl.exe -I -X POST http://localhost:8000/equipements et pour  | | |
| 14:29 | 5 | Expérience sur une copie du projet : base déplacée dans public/ avec DB_FILE modifié, puis remise dans data/. Test de quatre adresses avec curl. | | |
| 14:40 | 6 | Ajout des routes `/liste.php` et `/detail.php` dans routes.php. Test avec curl. | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant rtrim, /equipements et /equipements/ étaient traités différemment. Si aucune route ne correspond à /equipements/, alors ça retourne 404, alors que c'est 200 pour /equipements. Après rtrim, les deux liens pointent vers /equipements, avec un code 200.
> Réponse : Si la racine était le dossier du projet, les utilisateurs pourraient avoir accès à des fichiers qu'ils ne devraient pas voir, par exemple seance-03\data\pret.sqlite , qui contient les données de prêts . Avec public/ comme racine, le serveur répond 404 .

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : array_map renvoie un tableau d'entiers. Puis ... ouvre ce tableau et donne chaque élément à $action. PHP appelle la fonction dont le nom est dans $action, celle qui correspond à l'URL demandée.
> Réponse : 404 indique que le lien est vraiment inexistant, mais 405 permet de dire que ça existe, mais sous un autre verbe. Pour un 405, je vérifie si ça fonctionne pour d'autres verbes. Si c'est un 404, je dois vérifier que ça existe vraiment en base ou dans le code.
> Réponse : Avant intval, c'est une chaîne de caractères, et après, ça devient un nombre entier. On convertit dans le routeur pour éviter d'oublier lorsqu'à l'avenir on ajoutera une nouvelle action.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul, public/index.php. Les autres fichiers PHP sont en dehors de public/, donc le serveur ne les sert pas directement.
> Réponse : Chaque ancienne page contenait la connexion à la base, le header.php et le footer.php, la navigation avec le lien actif, et les badges d'état.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers qui contiennent des données sensibles doivent rester en dehors du dossier public, parce que tout ce qui est dans `public/` peut être téléchargé par n'importe qui.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, le tableau de bord. | Oui. |
| `GET /equipements/` | 200, la même page que `/equipements`. | Oui : `rtrim` retire la barre finale avant la comparaison avec les routes. |
| `GET /equipements/3?q=x` | 200, la fiche de l'équipement 3. | Oui : le chemin est isolé avec `parse_url`, donc `?q=x` n'empêche pas la route de correspondre. |
| `GET /equipements/999` | 404, « Équipement introuvable. » dans la mise en page. | Oui : le motif accepte 999, mais l'action ne trouve rien en base. |
| `GET /equipements/abc` | 404, « Page introuvable. ». | Oui : `\d+` refuse `abc`, donc aucune route ne correspond. |
| `POST /equipements` | 405, « Méthode non autorisée pour cette adresse. ». | Oui : l'adresse existe, mais seulement en GET. |
| `GET /prets/3/retour` | 405, « Méthode non autorisée pour cette adresse. ». | Oui : cette route n'existe qu'en POST. |
| `POST /prets/3/retour` (prêt déjà rendu) | 409, « Ce prêt est déjà rendu. », testé sur le prêt 1 qui est rendu dès l'initialisation. Sur le prêt 3, qui est en cours, la première requête donne 302 vers `/equipements/2`. | Oui : sans cette vérification, l'équipement serait remis à « Disponible » même s'il est prêté à quelqu'un d'autre. |
| `GET /index.php` | 404, « Page introuvable. ». | Oui : l'adresse publique de l'application est `/`, et `/index.php` n'est pas dans la table des routes. |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` répond 200. Le navigateur télécharge le fichier.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les trois, avec « Page introuvable. ».
- **Explication du risque** : Quand la base est dans `public/`, n'importe qui qui connaît l'adresse peut la télécharger.
- **Règle d'architecture retenue** : Tout ce qui n'est pas fait pour être envoyé tel quel au navigateur reste en dehors de `public/`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : J'ai fait les déclarartions des constantes et déplacé le db.php.
- **Prompt envoyé** : On est à 1.3 de la partie 1 et je me demandais si "faire en sorte que la connexion ne soit ouverte qu'une seule fois par requête, quel que soit le nombre d'appels à connecter()" revient à mettre l'appel de cette fonction dans index.php ou non. Et si non, comment je dervait le faire?
- **Réponse retenue (résumé)** : Il faut une variable static et charger config.php avant db.php. 
- **Réponse rejetée ou modifiée, avec la raison** : acceptée.
- **Vérification effectuée (documentation, test, relecture du code)** : -
- **Apprentissage (une phrase, avec vos mots)** : On met les configurations dans config.php et dans index.php on appelle config avant db.php.

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Essaye de faires les motifs qui correspondent à ce qui est accepté.
- **Prompt envoyé** : Pour 2.1, je sais faire les motifs mais là je ne comprends pas trop. Je sais que pour permettre d'avoir 3 dans /equipements/3, il faut mettre #(\d)^$# ou une chose dans ce genre. Mais pour refuser je ne sais pas. Je sais que les chaîne de caractères c'est une chose dans ce genre : #^$#. Du coup, tu me fait un TODO dans routes.php pour faire ce que l'instruction demande?
- **Réponse retenue (résumé)** : '#^/equipements/(\d+)$#'
- **Réponse rejetée ou modifiée, avec la raison** : acceptée.
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : Il fallait completer le trou. Je ne l'avait pas remarqué mais j'avais preque vrai.

### Échange n° 3

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : j'ai fait : classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté' => 'text-bg-warning',
        'En panne' => 'text-bg-danger',
        default => 'text-bg-secondary',
    };
}
- **Prompt envoyé** : Je passe à la partie 3, je suis dans helpers.php et je devrais faire la classe classe_etat() mais je ne suis pas sûre du syntaxe, est-ce que tu peux vérifier et me suggérer des corrections?
- **Réponse retenue (résumé)** : il faut déclarer la fonction function classe_etat(string $etat): string
- **Réponse rejetée ou modifiée, avec la raison** : acceptée
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 4

- **Partie / niveau** : partie 4, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : aucun.
- **Prompt envoyé** : Comment on fait des test POST avec curl ?
- **Réponse retenue (résumé)** : Pour tester un POST avec curl : `curl.exe -i -X POST http://localhost:8000/equipements`. Dans PowerShell, il faut écrire `curl.exe` et pas `curl`.
- **Réponse rejetée ou modifiée, avec la raison** : aucune.
- **Vérification effectuée (documentation, test, relecture du code)** : Test de 2 requêtes avec curl.
- **Apprentissage (une phrase, avec vos mots)** : `-i` affiche la réponse complète, `-I` affiche seulement les en-têtes, et `-X` choisit la méthode de la requête, par exemple `-X POST`.

### Échange n° 5

- **Partie / niveau** : partie 6, niveau 3
- **Essai seul avant le prompt (durée, résultat)** : aucun.
- **Prompt envoyé** : On est à la partie 6. Je choisi de faire le défi D. Est-ce que tu pourrais me donner la TODO list de ce que je dois faire dans l'ordre? Je sais que dans routes, on va rajouter les deux anciennes routes et faire une fonstion d'action de chaque dans actioins.php. Mais concrètement, comment faire?
- **Réponse retenue (résumé)** :
-  1) `rediriger()` reçoit un paramètre `$code`, 302 par défaut, et le passe à `header()` 
-  2) deux routes GET `/liste.php` et `/detail.php` dans `routes.php` 
-  3) deux actions : l'une lit `q` et redirige en 301 vers `/equipements`, l'autre vérifie `id` avec `filter_var` (404 si invalide) et redirige en 301 vers `/equipements/{id}` .
- **Réponse rejetée ou modifiée, avec la raison** : -
- **Vérification effectuée (documentation, test, relecture du code)** : Test des redirections.
- **Apprentissage (une phrase, avec vos mots)** :

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Parse error: syntax error, unexpected variable "$etat", expecting ")"` (src/helpers.php, ligne 13) | J'avais oublié le mot `function` devant classe_etat(). | Écrire `function classe_etat(string $etat): string`. | Lancer `php -l` sur le fichier après chaque modification. |
| `PHP Parse error: syntax error, unexpected identifier "href", expecting "," or ";"` (templates/layout.php, ligne 28) | Le lien « Équipements » mélangeait l'ancien code et le nouveau. | Refaire le lien sur le modèle du lien « Accueil ». | Corriger une ligne à la fois, puis relancer `php -l`. |
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : J'ai ajouté deux routes dans `routes.php` pour `/liste.php` et `/detail.php`.
- **Résultat** : `/liste.php` répond 301 vers `/equipements`. `/liste.php?q=Cam` répond 301 vers `/equipements?q=Cam`. `/detail.php?id=3` répond 301 vers `/equipements/3`. `/detail.php?id=abc`, `/detail.php` et `/detail.php?id=0` répondent 404. `POST /liste.php` répond 405.
- **Limites constatées** : `formulaire.php` et `retour.php` ne sont pas redirigés.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entrée unique est comme une porte d'un immeuble et où est redirigé les visiteurs selon leur demande.
> Il résout le problème de la séance 2 : chaque page était un fichier `.php` accessible directement, avec le `require`, l'en-tête et le pied de page répétés, et le `.php` dans l'adresse.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour éviter que des fichiers contenant des données sensibles ne soit accessible depuis le navigateur.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Ca contient le chemin demandé suivi des paramètres, par exemple `/equipements/3?q=cam`, sans le nom de domaine. 
> On isole le chemin avec `parse_url(..., PHP_URL_PATH)`, puis on retire la barre finale avec `rtrim`.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 c'est quand le lien demandé n'existe pas mais 405 c'est quand ça existe mais sous un autre verbe.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

>`ob_start()` commence à garder en mémoire tout ce qui est affiché. `ob_get_clean()` arrête cette capture et donne le texte gardé, qui est rangé dans `$contenu`.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** : Le trajet d'une requête : `index.php`, `repartir()`, l'action, `vue()`, le gabarit, puis `layout.php`.
- **Une notion encore floue** : -
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : -`
- **Part du travail assistée par l'IA** (estimation en %) : environ 50 %.
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les actions sont des fonctions globales rangées dans un seul fichier, `actions.php`.
  2. Le SQL, la lecture de `$_GET` et `$_POST` et la validation sont mélangés dans les actions.
  3. Les clés du tableau de `vue()` et les variables des gabarits doivent porter le même nom, mais rien ne le vérifie, et les tests se font à la main avec curl.
- **Question à poser en début de séance 4** : -

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☒ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
