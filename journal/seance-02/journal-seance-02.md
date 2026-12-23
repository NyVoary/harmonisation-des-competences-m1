# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003657 |
| **Nom et prénom** | RAHERIMANDIMBY Ny Voary Tolojanahary |
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/NyVoary/harmonisation-des-competences-m1.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 7fd1a62 |
| **Système et version de PHP** | Windows, PHP 8.5.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 15:16 | 1 | Copie des codes pour `schema.sql`, `db.php` et `init.php`. Remplissage des trous. Execution de `php init.php` et ca a bien affiché les 4 équipements. Vérification de la création et de l'état de `pret.sqlite` en git. Deuxième test de `php init.php`. | - | - |
| 15:38 | 2 | Copie des blocs de code dans `liste.php`. Boucle if pour l'affichage des badges. Correction de syntaxe. | L'ordre d'ouverture et de fermeture des caractères spéciaux qui caractérisent le mélange entre les codes HTML et la logique de PHP. | Demande de rectification à IA. |
| 16:02 | 3 | Lecture des instructions. Délégations des tâches avec explications à IA et demande d'explications sur des notions flous. Relecture des réponses et test des résultats dans navigateur. | Le nombre d'équipements affichés que 2. Test de cas vide avec `novalidate` sur `<form action="formulaire.php" method="post">`. Test date de retour antérieur à la date de sortie. Test valide. | Comportement normal après vérification à la main en base en fonction des équipements disponibles. |
| 16:52 | 4 | Lecture des instructions et écriture de prompt. Lecture et copie de chaque bout de code dans les TODOs donnés. Suppression du lien de détail dans le navbar pour ne pas pointer vers une page avec erreur 404. Test en navigateur pour les trois status de disponibilité. | - | - |
| 17:14 | 5 | Copier dans `header.php` et dans `footer.php` les codes communs aux pages existantes. Modifier les pages pour faire un include des ces deux fragements. | Mettre le titre de la page et le lien actif selon la page active. | Demander à IA de corriger ce que j'ai déjà fait. |
| 17:43 | 6 | Lecture instruction et demande d'aides dans les démarches. | - | - |
| 18:29 | 7 | Nouvelle page `accueil.php`. Redirection dans `index.php` modifiée. | - | - |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Les deux executions donnent le même résultat carschema.sql `DROP` les tables avant de les recréer.
>
> Réponse : `PDO::ERRMODE_EXCEPTION` renvoie une erreur visible et qu'on peut gérer avec `try/catch`.
>
> Réponse : parce qu'on l'a mis dans `.gitignore`. Ca indique quels fichiers n'est pas suivie.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?=` est un raccourci de `<?php echo` : même résultat mais longueur d'écriture différente.
>
> Réponse : `(int)` force la valeur à être un nombre, ça évite d'injecter du code ou de casser l'attribut `href`.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : [J'ai oublié de répondre. J'ai fait le test mais à ce stade où j'en suis, je suis directement redirigée vers la page de détail de l'emprunt.]

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 32 lignes (header et footer).
>
> Réponse : `include` dit d'injecter un fragement de code à un emplacement en particulier `require` fait appel à un code et ne démare que ci ce qu'on a importé est en état.
>
> Réponse : la sécutité des données.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Liste d'erreurs | Oui |
| E-mail invalide | Erreur en mentionnant l'invalidité de l'email | Oui |
| Retour antérieur à la sortie | Erreur en disant que la date est antérieur à la date de sortie. | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | - | - |
| Actualisation (F5) après enregistrement | - | - |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | - | - |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : Valeur saisie (`Cam`) et résultat (1 ligne)
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  - requête obtenue : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - résultat affiché : 4 équipements
  - explication : le `'` ferme la chaîne puis `OR` ajoute du SQL
- **Correction appliquée** (copiez la ligne de code) : `SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference'`
- **Résultat après correction** : 0 ligne (la requête préparée fonctionne)

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : une fenêtre s'ouvre et dans la page de détail, il n'y a pas de nom affiché.
- **Explication** : Le navigateur lit `<script>alert('XSS')</script>` comme une balise et pas comme du texte.
- **Correction appliquée et résultat** : `e()` convertit `<` et `>` en `&lt;` et `&gt;`. Le texte s'affiche.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : J'ai répondu à la question 1 avec :

  > Réponse : Je n'ai trouvé aucun comportement en particulier qui diffère le deuxieme du premier execution.
  >
  > Réponse : `PDO::ERRMODE_EXCEPTION` traite les erreurs comme une exception et les font remonter.
  >
  > Réponse : parce qu'on l'a mis dans `.gitignore`. Ca indique quels fichiers n'est pas suivie.

  mais je ne suis pas sûre.
- **Prompt envoyé** : Je viens de répondre à la question de la partie 1 pour la séance 2 mais je ne suis pas sûre de mes réponses. Notamment sur le rôle de `PDO::ERRMODE_EXCEPTION`. Est-ce que tu peux regarder mes réponses et me corriger si j'ai mal compris?
- **Réponse retenue** (résumé) : Je me suis rendue compte des deux premières lignes de schema.sql. Ca DROP les tables à chaque fois que init.php est relancé. En particulier, `PDO::ERRMODE_EXCEPTION` donne un message clair lors d'un echec de requête.
- **Réponse rejetée ou modifiée**, avec la raison : modfifiée, trop long à retenir et à expliquer.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : -
- **Apprentissage** (une phrase, avec vos mots) : Les deux executions donnent le même résultat carschema.sql DROP les tables avant de les recréer. `PDO::ERRMODE_EXCEPTION` renvoie une erreur visible et qu'on peut gérer avec try/catch.

### Échange n° 2

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt** :

  ```php
  <tbody>
    <?php foreach ($equipements as $eq): ?>
      <tr>
        <td><?= e($eq['reference']) ?></td>
        <td><?= e($eq['designation']) ?></td>
        <td><?= if (e($eq['etat']) === 'Disponible') {
      <span class="badge text-bg-success">Disponible</span>
          echo 'Disponible';
          } else if (e($eq['etat']) === 'Prêté') {
            <span class="badge text-bg-warning">En prêt</span>
            echo 'Indisponible';
            } else if (e($eq['etat']) === 'En panne') {
            <span class="badge text-bg-danger">En panne</span>
            echo 'Indisponible';
            } ?></td>
        <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
  ```
- **Prompt envoyé** : S'il te plait, je suis perdue avec l'ordre des caractères dans @seance-02/liste.php . Je sais que la logique est de faire un boucle if et d'afficher les badges en fonction de l'état de disponibilité du produit. Mais je coince avec le syntaxe, tu corriges s'il te plait?
- **Réponse retenue** :

  ```php
  <tbody>
    <?php foreach ($equipements as $eq): ?>
      <tr>
        <td><?= e($eq['reference']) ?></td>
        <td><?= e($eq['designation']) ?></td>
        <td>
          <?php if ($eq['etat'] === 'Disponible') { ?>
            <span class="badge text-bg-success">Disponible</span>
          <?php } elseif ($eq['etat'] === 'Prêté') { ?>
            <span class="badge text-bg-warning">En prêt</span>
          <?php } elseif ($eq['etat'] === 'En panne') { ?>
            <span class="badge text-bg-danger">En panne</span>
          <?php } ?>
        </td>
        <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
  ```
- **Réponse rejetée ou modifiée** : relue et acceptée.
- **Vérification effectuée** : -
- **Apprentissage** : on utilise la syntaxe avec deux-points pour les boucles dans un fichier HTML et PHP. Le HTML se trouve entre les lignes de PHP. Pour comparer, on utilise directement `$eq['etat']`.

### Échange n° 3

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt** :

  > Réponse : `<?=` sert à afficher une valeur et `<?php echo` aussi. Aucune différence entre les deux.
  >
  > Réponse : Pour bien être sûr que le format de l'id soit en entier et non une chaîne de caractère.
- **Prompt envoyé** : Je viens de répondre aux questions de la partie 2, j'ai tout juste ou tu trouves que j'ai mal compris une notion?
- **Réponse retenue** : `<?=` est un raccourci de `<?php echo` : même résultat mais longueur d'écriture différente. `(int)` force la valeur à être un nombre, ça évite d'injecter du code ou de casser l'attribut `href`.
- **Réponse rejetée ou modifiée** : acceptée.
- **Vérification effectuée** : -
- **Apprentissage** : `<?= ... ?>` n'a pas besoin de point-virgule, mais il n'accepte qu'une expression à afficher. Un `(int)` garantit que ce qui est écrit dans l'URL est uniquement un nombre.

### Échange n° 4

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : lecture du cahier de charge.
- **Prompt envoyé** :

  > Je suis à la partie 3. J'ai lu les directives et tout me semble assez clair. Niveau logique, je comprends ce qu'on doit avoir dans la page formulaire.php, mais je suis bloquée au niveau de la syntaxe. Du coup, je te demande de me mettre en commentaire les lignes exactes des TODOs de ce que je dois écrire. Mais voici ce qu'on doit faire en gros :
  >
  > - éditer index.php pour faire communiquer les pages entre elles. On choisira liste.php comme point d'entrée.
  > - éditer formulaire.php pour avoir les options des équipements par un GET venant de la base et sur le bouton submit on fera un POST pour envoyer notre requête.
  > - le format formulaire.php?equipement=$id pré-sélectionne l'équipement de cet id dans la liste déroulante.
  > - pour que la soumission soit valide, il faut que le nom, l'email, les deux dates et la disponibilité de l'équipement soient tous contrôlés.
  > - éditer le bouton submit pour qu'en cas de succès, on soit redirigé vers la page liste.php. En cas d'erreur, on reste sur la même page, mais avec des erreurs bien explicites et les valeurs saisies retenues.
  >
  > "Requêtes SQL préparées pour toute valeur venant du formulaire" : je sais qu'il faut faire une requête SQL préparée mais je ne suis pas sûre d'avoir compris la condition.
  >
  > Par contre, je n'ai pas très bien compris ce que "Tout affichage de valeur saisie est échappé" veut dire. Tu peux me l'expliquer et me donner le TODO aussi?
  >
  > Mais si tu trouves que j'ai mal compris certains points, tu peux m'avertir pour qu'on puisse en discuter avant que tu ne fasses des modifications?
- **Réponse retenue** : "Requêtes SQL préparées pour toute valeur venant du formulaire" : aucune valeur qui vient de l'utilisateur ne doit être collée dans le texte SQL. "Tout affichage de valeur saisie est échappé" :  chaque fois qu'on réaffiche dans la page un texte tapé par l'utilisateur, on le passes par `e()`.
- **Réponse rejetée ou modifiée** : acceptée.
- **Vérification effectuée** : -
- **Apprentissage** : Les options viennent d'une requête SQL `SELECT` sur la base. De plus, seuls les équipements à l'état « Disponible » doivent apparaître. Quand on ouvre une page, le navigateur fait une requête GET et PHP affiche.

### Échange n° 5

- **Partie / niveau** : partie 4, niveau 2
- **Essai seul avant le prompt** : Lecture des instructions.
- **Prompt envoyé** :

  > On est maintenant à la partie 4. On va travailler comme avant : je te donne les instructions sur ce qu'on doit faire logiquement et tu me donnes les TODOs sur les lignes concernées. Si j'ai mal compris une instruction dans le cahier, on en discute avant que tu ne fasses des modifications.
  >
  > Voici ce qu'on va faire donc :
  >
  > - On travaille dans detail.php.
  > - Le format de l'URL est detail.php?id=$id et on est redirigé vers la page de détail de l'équipement qui correspond à cet id.
  > - On reprend exactement le format actuel de ce qui existe, sauf que les données viennent de la base et ne sont pas statiques.
  > - Si l'id renseigné dans l'URL est inexistant dans notre base ou invalide (le format par exemple ou le type), ça renvoie une erreur 404.
  > - On fait une boucle if pour checker la disponibilité de l'équipement de l'id en particulier en base. Si c'est disponible, le bouton Emprunter est visible. Dans le cas contraire, les détails s'affichent mais pas le bouton.
  > - Même contrainte que la partie précédente : Requête préparée, affichage échappé. Pour ce dernier cas, pour que je sois bien sûre d'avoir bien compris, tu pourrais me le réexpliquer et me dire à quel TODO ça se rapporte ?
  > - Quand le bouton "Emprunter" est disponible, si on clique dessus, on est rediriger vers formulaire.php?equipement=$id.
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** : acceptée.
- **Vérification effectuée** : -
- **Apprentissage** : -

### Échange n° 6

- **Partie / niveau** : partie 5, niveau 2
- **Essai seul avant le prompt** : fragmenter header et footer et faire des includes dans les pages existantes.
- **Prompt envoyé** : On est à la partie 5. J'ai fait les deux fragments mais j'ai besoins d'aide pour personnaliser les titres et le lien actif en fonction de la page active. Je sais qu'on peut faire cela en Php avec un genre de notatioin clé, valeur mais j'ai oublié. Tu peux me corriger?
- **Réponse retenue** : faire un tableau associatif nom de la page => titre de la page au début de header.php.
- **Réponse rejetée ou modifiée** : acceptée.
- **Vérification effectuée** : -
- **Apprentissage** : -

### Échange n° 7

- **Partie / niveau** : partie 6, niveau 2
- **Essai seul avant le prompt** : lecture instruction.
- **Prompt envoyé** :

  > Nous sommes à la partie 6, expérience A. Nous allons toujours travailler comme avant. Voici ce qui est attendu :
  >
  > - Modifier la page liste.php pour avoir un champ de recherche. On peut y rechercher le nom de l'équipement. La requête est GET et l'URL est liste.php?q=…
  > - Faire une requête SQL avec une contrainte LIKE, si je ne me trompe, pour pouvoir comparer ce qui est dans l'URL avec ce qui se trouve en base.
  >
  > Je ne suis pas sûre d'avoir compris la 3e instruction.
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** : acceptée.
- **Vérification effectuée** : -
- **Apprentissage** :

### Échange n° 8

- **Partie / niveau** : partie 7, niveau 3
- **Essai seul avant le prompt** : essaie de faire la requêtes.
- **Prompt envoyé** :

  > On va faire le défi  4 dans la partie 7. Tu me donnes le TODO?
  >
  > La requete est de selectionner les nombres des équipement regroupé par status. C'est un SELECT nom, COUNT(*) FROM equipements GROUP BY status, je crois.
- **Réponse retenue** : `SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat`
- **Réponse rejetée ou modifiée** : acceptée.
- **Vérification effectuée** : -
- **Apprentissage** : -

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : Création de `accueil.php`. Requête unique `SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat`. Un tableau `$compteurs` avec les 3 états à 0, rempli par un `foreach`. Affichage dans des cartes Bootstrap avec les mêmes badges que la liste. Ajout de la clé `'accueil'` et du lien « Accueil » dans `inc/header.php`.
- **Résultat** (captures dans `journal/seance-02/captures/`) : `accueil.php` affiche 2 disponibles, 1 en prêt et 1 en panne, comme dans la base.
- **Limites constatées** : Un nouvel état dans la base doit être ajouté à la main dans `$compteurs` et dans les cartes. Les badges sont écrits en dur, comme dans `liste.php` et `detail.php`.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET base à affichage. POST affichage vers base.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> -

**3. Rôle de `htmlspecialchars`, et faille évitée**

> -

**4. Pourquoi rediriger après un POST réussi ?**

> Pour vérifier tout de suite ce qui a changé.

**5. Différence entre `include` et `require`**

> `include` injecte un fragement de code et tout fonctionne même si le bout de code a des défauts. `require` est plus strict et fait planter une page s'il y a erreur.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

>

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** : échappement XSS et requêtes préparées
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : -
- **Part du travail assistée par l'IA** (estimation en %) : 28%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Le `require` de `inc/db.php` et l'appel à `connecter()` sont répétés dans chaque page.
  2. Les badges d'état sont écrits en dur dans `liste.php`, `detail.php` et `accueil.php`.
  3. Le SQL et la validation du formulaire sont mélangés au HTML dans les pages.
- **Question à poser en début de séance 3** : -

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☒ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
