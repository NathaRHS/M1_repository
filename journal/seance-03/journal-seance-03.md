# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** |3563  |
| **Nom et prénom** |RAHARISON Harena Nathanael Sylvano  |
| **Date** |26-12-2026  |
| **Durée réelle** | |
| **Dépôt public** |  |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** |Windows 11, PHP 8.3.31 (ZTS)  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☑ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☑ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☑ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☑ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

Code répété dans plusieurs pages , Logique SQL et HTML mélangé

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 09:21 | 1 | séparation des fichiers | difficulté à se souvenir des noms précis de certaines fonctions | consultation doc |
| 10:04 | 2 | construction d'un vrai routeur et de la logique derrière, uniformisation des requêtes et gestion des erreurs | la fonction `erreur` n'était construite nulle part | construction de la fonction |
| 11:08| 3 | migration des pages vers des actions, des vues et un layout commun | l'éditeur signalait `$contenu` comme variable non définie dans `layout.php` | compris que `$contenu` est créée par `vue()` avec `ob_start`, donc l'alerte est sans danger |
| | 4 | pause déjeuner, reprise de la partie 4 à suivre ; tests des 9 requêtes du tableau de la section 3 | | |
| | 5 | expérience : base déplacée dans `public/` puis remise dans `data/`, test des adresses | | |
| | 6 | défi B : message de confirmation après un prêt ou un retour (session PHP) | | |

### Elements qui changent selon l'adresse visitée
- Uri
- chemin
- Requêtes 

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : avant rtrim **/equipements** et **/equipements/** était considéré comme deux chemins différents à cause de la comparaison avec === , l'utilisateur pouvait alors tomber sur une erreur 404.
>  public/ est la racine du serveur parce que c'est le seul dossier dont les fichiers sont accessibles depuis le navigateur. Avec php -S localhost:8000 -t public. Sinon tout le monde aurait accès à tous les autres fichiers sensibles.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : L'opérateur ... transforme un tableau en arguments séparés : $action(...[3]) revient à écrire $action(3)
> 404 signifie que la route appelée n'existe pas , 405 signifie que la route existe mais que la methode [POST ou GET] n'est pas accepté pour lla route
> Les paramètres capturés par l'expression régulière sont des chaînes de texte (`"3"`). `intval` les convertit en entiers (`3`) dès le routeur : les actions reçoivent directement un `int $id`, et une valeur non numérique ne peut pas arriver jusqu'à la requête SQL.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul fichier PHP est accessible directement depuis le navigateur : `public/index.php`. Tous les autres (`src/`, `templates/`) sont appelés par lui.
> Chaque ancienne page répétait l'ouverture de la connexion à la base, l'en-tête et le pied de page (`inc/header.php`, `inc/footer.php`), la lecture de `$_GET` / `$_POST` et les affichages d'erreur. Tout cela est maintenant écrit une seule fois : la connexion dans `db.php`, la mise en page dans `layout.php`, les erreurs dans `erreur()`.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : ils doivent rester en dehors du dossier public (ici dans `data/` et `src/`), car tout ce qui est dans `public/` est téléchargeable par n'importe qui. Seul `index.php` y a sa place.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 (page d'accueil) | Oui : la route `/` existe |
| `GET /equipements/` | 200 (liste) | Oui : `rtrim` retire le `/` final, donc même route que `/equipements` |
| `GET /equipements/3?q=x` | 200 (détail de l'équipement 3) | Oui : la route existe, `?q=x` ne fait pas partie du chemin et est ignoré |
| `GET /equipements/999` | 404 | Oui : la route existe mais l'équipement n'existe pas, `action_detail` appelle `erreur(404)` |
| `GET /equipements/abc` | 404 | Oui : le motif `(\d+)` n'accepte que des chiffres, aucune route ne correspond |
| `POST /equipements` | 405 | Oui : le chemin existe mais seulement en GET, donc méthode non autorisée |
| `GET /prets/3/retour` | 405 | Oui : le retour n'existe qu'en POST (une action qui modifie les données ne doit pas être faite par un simple lien) |
| `POST /prets/3/retour` (prêt déjà rendu) | 409 (302 la première fois) | Oui : la route et le prêt existent, mais l'état actuel (déjà rendu) empêche l'action, d'où 409 « conflit » |
| `GET /index.php` | 404 | Oui : l'adresse officielle du point d'entrée est `/`, aucune route `/index.php`, donc une seule adresse par page |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` renvoie 200 : le navigateur propose de télécharger tout le fichier de la base (il commence par « SQLite format 3 »), donc n'importe qui peut récupérer toutes les données.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : `/src/db.php` → 404, `/templates/layout.php` → 404, `/data/pret.sqlite` → 404 (ces fichiers sont hors de `public/`, le serveur ne les voit pas).
- **Explication du risque** : tout fichier placé dans `public/` est servi tel quel. Une base placée là se télécharge en entier ; du code ou un fichier de configuration (avec des mots de passe) pourrait être lu ou téléchargé.
- **Règle d'architecture retenue** : seul `public/` est exposé. Le code, la configuration, les mots de passe et les bases de données restent en dehors de `public/`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 2
- **Essai seul avant le prompt (durée, résultat)** : 10mn
- **Prompt envoyé** : Rôle de Racine et Nom application
- **Réponse retenue (résumé)** : RACINE est le chemin du dossier du projet à partir duquel on construit les autres chemins, et NOM_APPLICATION est le nom affiché de l'application, défini à un seul endroit.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : Au lieu de partit alors de "__DIR__" qui part ici de src , on part alors de seance-03.

### Échange n° 2

- **Partie / niveau** : 2
- **Essai seul avant le prompt (durée, résultat)** : 5min
- **Prompt envoyé** : que signifie l'opérateur ...
- **Réponse retenue (résumé)** : `...` transforme un tableau en arguments séparés : `$action(...[3])` revient à écrire `$action(3)`.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `router.php`, puis test de la route `/equipements/3` qui appelle bien `action_detail(3)`.
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 3

- **Partie / niveau** : 3
- **Essai seul avant le prompt (durée, résultat)** : 5min
- **Prompt envoyé** : undefined variable contenu
- **Réponse retenue (résumé)** : `$contenu` est créée par `vue()` (`ob_start` puis `ob_get_clean`) avant d'inclure `layout.php` ; l'éditeur ne le voit pas, l'alerte est sans danger.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : page ouverte dans le navigateur, le contenu s'affiche bien dans le layout.
- **Apprentissage (une phrase, avec vos mots)** :


### Échange n° 4

- **Partie / niveau** : 3 à 6
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** : demandes de type « fais-le », « complète », « remplis » pour les actions (détail, formulaire, enregistrement, retour), le layout, `erreur()`, les tests du routeur et le défi B
- **Réponse retenue (résumé)** : code écrit ou complété par l'IA pour les parties 3 à 6, avec tests sur une copie du projet
- **Réponse rejetée ou modifiée, avec la raison** : renommage de `message_flash` en `poser_message` / `lire_message`
- **Vérification effectuée (documentation, test, relecture du code)** : tests `curl` faits par l'IA ; à refaire par moi
- **Apprentissage (une phrase, avec vos mots)** :


## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Undefined variable '$contenu'` (`templates/layout.php`) | `$contenu` n'est pas créée dans le fichier : elle vient de `vue()` qui inclut le layout | aucune, l'alerte est sans danger | savoir que `vue()` fournit `$contenu` et `$titre` aux gabarits |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : `session_start()` en tête de `public/index.php` ; `poser_message()` range un texte dans `$_SESSION['message']` avant la redirection ; `lire_message()` le lit et le supprime ; `layout.php` affiche une alerte si un message existe. Code écrit par l'IA, relu et testé (voir journal IA).
- **Résultat** (captures dans `journal/seance-03/captures/`) : après un prêt, « Prêt enregistré. » s'affiche une fois sur la fiche ; après un retour, « Retour enregistré. » ; un rechargement de la page fait disparaître le message.
- **Limites constatées** : seul un message de succès est géré (pas d'erreurs ni de types de messages) ; le message est lié à la session du navigateur.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
