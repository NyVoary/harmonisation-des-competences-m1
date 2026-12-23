# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003657 |
| **Nom et prénom** | RAHERIMANDIMBY Ny Voary Tolojanahary |
| **Date** | 21/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/NyVoary/harmonisation-des-competences-m1.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 41ea48a |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 17:09 | 1 | Copie du code de base de `liste.html`. Remplissage des `___`. Ajout de 3 équipements. Test dans navigateur. Erreur 503 pour https://validator.w3.org/ donc, test pas encore passé (capture d'écran disponible dans `journal\seance-01\captures\image.png`) | A part l'erreur 503, rien de particulier | - |
| 17:23 | 2 | Copie du squelette et remplissage des trous. Test dans navigateur. Test de la validation native. Et test de focus des champs à ramplir dans la formulaire. | - | - |
| 17:42 | 3 | Copie des 2 boutd de code dans `liste.html` et dans `formulaire.html`. Suivi des instructions TODOs. | Compréhension du sujet. | Demande d'explication à IA. |
| 18:29 | 4 | Navigation dans navigateur et modifications des dimensions en 360x1280px puis en 768x1280px. Captures d'écrans de liste.html et de formulaire.html | Incompréhension du sujet. | J'ai laissé comme tel parce que je ne savais plus où revenir à l'état d'origine pour les mobiles. |
| 18:54 | 5 | Copie du `liste.html` et rajout d'un nouveau lien `detail?html`. Construction de la page en suivant l'image d'instruction. Test des liens dans le navigateur. | Faire le lien entre Emprunter et la page de formulaire. | J'ai repris le bouton "Voir" dans `liste.html`. |
| 19:10 | 6 | Ajouter de `:root` dans `style.css`. Modification des classes des `nav` dans les 3 pages et test dans le navigateur. | - | - |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule.
>
> Réponse : Il faut `thead` et `tbody` pour bien faire la distinction entre les en-têtes et les corps des tableaux.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` est utilisé pour ce qui est côté navigateur et doit être unique tandis que `name` est utilisé pour ce qui est côté serveur comme clé de données et peut ne pas être unique.
>
> Réponse : C'est `name` qui servira à PHP.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Le navbar se replie à 768px.
>
> Réponse : La classe qui commande le seuil : la classe `md`.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 2, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 1 min, j'ai répondu à la question quelle différence entre `id` et `name` mais je n'étais pas sûre de mes réponses. Alors j'ai demandé une clarification. J'ai répondu : "`id` c'est pour les attributs CSS et `name` c'est le nom des labels des valeurs des champs."
- **Prompt envoyé** : Est-ce que je dis vrai dans la réponse pour la distinction entre `id` et `name`? Si non, est-ce que tu pourrais me l'expliquer?
- **Réponse retenue** (résumé) : `id` est un identifiant unique d'un élément dans la page. Il sert à relier le label et le champ et à cibler l'élément avec le CSS et/ou JavaScript. `name` n'est pas le nom d'un label : c'est la clé de la valeur envoyée au serveur.
- **Réponse rejetée ou modifiée**, avec la raison : modifiée, correct mais trop verbeux pour être retenue comme base d'explication.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : lecteur de StackOverflow dans https://stackoverflow.com/questions/1397592/difference-between-id-and-name-attributes-in-html et ça semble donner les mêmes explications.
- **Apprentissage** (une phrase, avec vos mots) : `id` est utilisé pour ce qui est côté navigateur et doit être unique tandis que `name` est utilisé pour ce qui est côté serveur comme clé de données et peut ne pas être unique.

### Échange n° 2

- **Partie / niveau** : partie 3, niveau 2
- **Essai seul avant le prompt** : 5 min, j'ai fait les deux premières instructions mais le tableau est un peu ambigu pour moi. Alors j'ai demandéd un peu d'aide dans les explications.
- **Prompt envoyé** : Je suis dans la partie 3, niveau 2. Je ne pense pas avoir très bien compris ce dont on attends de moi à l'issue de cette partie. Tu pourrais m'expliquer? J'ai fini de faire les deux premières indications mais je bloque à la lecture du tableau. Est-ce que tu pourrais m'iniquer par des commentaires où est-ce que je dois faire quoi exactement parce que je suis perdue.
- **Réponse retenue** : Reprendre `liste.html` et `formulaire.html` pour les habiller avec les classes Bootstrap.
- **Réponse rejetée ou modifiée** : réponse acceptée.
- **Vérification effectuée** : -
- **Apprentissage** :

### Échange n° 3

- **Partie / niveau** : partie 6, niveau 3
- **Essai seul avant le prompt** :
- **Prompt envoyé** : On est à la partie 6, niveau 3. Est-ce que tu pourrais m'indiquer par des TODOs où mettre quoi dans les pages html et comment faire pour définir les couleurs dans style.css?
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : redéfinir les couleurs de base dans `:root` dans `seance-01\css\style.css`. Trouver la convertion en rgb des deux couleurs. Remplacer `bg-dark` par `bg-primary` dans `<nav>`.
- **Résultat** (captures dans `journal/seance-01/captures/`) : la navigateur est passé de dark à bleu ITU et les badges des status sont passés à vert ITU.
- **Limites constatées** : peu de contraste pour le visuel.

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `thead` : en-tête de tableau, `tbody` : corps de tableau, `head` : en-tête de page et `main` : corps de la page.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> `for` c'est pour assosier avec le `name` pour le côté serveur de la valeur renseigner dans le champ et `id` c'est pour l'`id` côté navigateur du champ.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 500px et 900px seront diviser par 6 lignes égales.

**4. Différence entre `container` et `container-fluid`**

> -

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> `style.css` est lu en premier avant les attributs Bootstrap par défaut.

**6. Intérêt et coût d'un framework CSS**

> Intérêt c'est que c'est universel et simple à faire et les styles sont directements construites.

---

## 7. Bilan

- **Une notion maintenant claire** : comment personnaliser une couleurs via le `:root`.
- **Une notion encore floue** : l'ordre des classes Bootstrap.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : -
- **Part du travail assistée par l'IA** (estimation en %) : 20%
- **Question à poser en début de séance 2** : Est-il possible de vraiment se souvenir des ordres des classes Bootstrap au fil des années?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
