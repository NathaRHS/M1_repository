# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** |3563|
| **Nom et prénom** |RAHARISON Harena Nathanael Sylvano|
| **Date** |29-12-2026|
| **Durée réelle** | environ 2 h 20 (de 22:10 à 00:30, d'après le journal et l'historique des commits) |
| **Dépôt public** | https://github.com/NathaRHS/M1_repository |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | `5ecd582` (partie 5), puis le commit de la partie 6 et du journal final |
| **Système et version de PHP** | Windows 11, PHP 8.3.31 (ZTS) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☑ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☑ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☑ |
| Écrire un test automatisé simple | ☐ | ☑ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☑ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

Le SQL dans les actions sera déplacé dans les modèles Equipement et Pret. Les contrôleurs appelleront ces modèles pour récupérer ou modifier les données.

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|22:10| 1 | J’ai créé la classe Database pour réutiliser la connexion SQLite et complété les méthodes du modèle Equipement.| | |
|22:31| 2 | J’ai complété le chargeur automatique et vérifié que `Equipement::tous()` affiche les 4 équipements triés par référence. | Après le déplacement de `config.php`, `src/db.php` cherchait encore le fichier dans `src/`.|J’ai corrigé le chemin, puis lancé `php init.php` et `php essai.php`.|
|23:27| 3 | J’ai transformé le routeur en classe, créé les contrôleurs et complété le modèle Pret. | La vue d’accueil attendait une liste de lignes avec etat et nombre, alors que Equipement::decompte() renvoyait un tableau état => nombre. | J’ai converti le tableau dans AccueilController::index() avant de le transmettre à la vue. J’ai aussi vérifié l’enregistrement et le retour d’un prêt avec SQLite en mémoire. |
|23:49| 4 | J’ai chargé schema.sql dans une base SQLite temporaire et testé les modèles Equipement et Pret. | Windows refusait de supprimer le fichier temporaire, car la connexion PDO était encore ouverte. | J’ai fermé la connexion avec Database::deconnexion() avant de supprimer le fichier. Le script s’exécute désormais sans cet avertissement. |
|00:02| 5 | règle des 14 jours dans `Pret::valider()` ; audit des dépendances avec `grep` | ne connaissais pas la méthode `DateTime` qui calcule l'écart entre deux dates (essais avec `self::dateValide`, puis `between`) ; l'ancienne règle des dates avait été remplacée au lieu d'être complétée | méthode `diff()` trouvée avec l'aide de l'IA , première essai avec between()  ; ancienne règle remise à côté de la nouvelle, et deux tests ajoutés (15 jours refusé, retour antérieur refusé) |
| | 6 | défi B : page `/prets/retards` (modèle, route, contrôleur, vue, test) | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static signifie que la méthode appartient à la classe. Je peux donc appeler Database::connexion() sans créer d’objet Database.
>Elle est static pour éviter de recréer la fonction à chaque appel
>self designe la classe dans laquelle la méthode est écrite et this désigne l'objet courant ou appellant.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle le chargeur lorsqu’il rencontre une classe qui n’a pas encore été chargée.
> Si le fichier porte un autre nom, le chargeur ne le trouve pas au chemin attendu. PHP ne peut alors pas utiliser la classe et affiche une erreur « Class not found ».


**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : Le routeur doit pouvoir l’appeler depuis l’extérieur de la classe Controller pour afficher une erreur 404 si aucune route ne correspond au chemin, ou 405 si le chemin existe mais que la méthode HTTP est refusée.
>Pret::valider() rassemble les règles du prêt au même endroit. On peut les réutiliser et les tester sans navigateur.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Le script tests/modeles.php appelle directement les modèles Equipement et Pret. Il vérifie leurs résultats et les changements dans la base de test. Comme il n’envoie aucune requête HTTP, il ne vérifie pas le routage, les contrôleurs ni l’affichage des vues. Pour vérifier ces éléments, je peux lancer le serveur et utiliser le navigateur

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : la règle des 14 jours a demandé de modifier un seul fichier : `app/Models/Pret.php` (méthode `valider()`). Les contrôleurs, les vues et les routes n'ont pas changé.
> En séance 2, la validation était dans `formulaire.php`, donc le nombre de fichiers aurait été à peu près le même. Mais la règle aurait été mélangée avec le HTML, le SQL et la lecture de `$_POST`, impossible à tester sans navigateur, et à recopier si une autre page enregistrait un prêt. Maintenant elle est écrite une seule fois, dans le modèle, et testable dans `tests/modeles.php`.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 13 écrites, 13 réussies (13 « OK », 0 « ÉCHEC », code de sortie 0) | Oui : au moins 8 demandées |
| `grep -rn "Database" app/Controllers app/Views` | aucune ligne affichée | Oui : aucun contrôleur ni vue n'appelle `Database` |
| `grep -rnE "echo|<html|<div" app/Models` | aucune ligne affichée | Oui : aucun HTML ni affichage dans les modèles |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | aucune ligne affichée | Oui : les modèles et les vues ne lisent pas la requête |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | `/`, `/equipements`, `/equipements/1`, `/prets/nouveau` : 200 ; `/equipements/999`, `/equipements/abc`, `/index.php` : 404 ; `POST /equipements`, `GET /prets/3/retour` : 405 ; `POST /prets/nouveau` valide et `POST /prets/3/retour` : 302 ; 2e retour : 409 ; prêt 999 : 404 | Oui : mêmes adresses et mêmes codes qu'à la séance 3 |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : un prêt dont la date de retour prévue dépasse la date de sortie de plus de 14 jours est refusé (`DateTime::diff()`). Un seul fichier modifié : `app/Models/Pret.php` (méthode `valider()`).
- **Même modification dans la séance 2 : fichiers concernés** : `formulaire.php`, qui contenait la validation. Le nombre de fichiers aurait été le même, mais la règle aurait été mélangée au HTML, au SQL et à `$_POST`, et à recopier dans toute autre page qui enregistre un prêt.
- **Conclusion sur la séparation des responsabilités** : une règle de gestion a une seule place, le modèle. Elle est écrite une fois, les contrôleurs et les vues n'ont pas à changer, et elle peut être testée sans navigateur avec `tests/modeles.php`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :2
- **Essai seul avant le prompt (durée, résultat)** : 5min
- **Prompt envoyé** :pourquoi Router est il introuvable dans index.php
- **Réponse retenue (résumé)** : de créer un objet de la classe App\Core\Router avec new Router(...). Le chargeur trouve bien le fichier app/Core/Router.php, mais ce fichier déclare seulement la fonction repartir() de la séance 3. PHP affiche donc « Class not found »
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :c'est dans la partie 3 que cela est traité
- **Apprentissage (une phrase, avec vos mots)** : relire le code et bien relir le journal


### Échange n° 2

- **Partie / niveau** — Partie 3, niveau 2 (semi-guidé).
- **Essai seul avant le prompt (durée, résultat)** — Je cherchais à comprendre comment les données du contrôleur deviennent des variables dans la vue.
- **Prompt envoyé** — À quoi sert `extract($donnees, EXTR_SKIP)` ? Est-ce qu’on peut l’utiliser dans ce TP ?
- **Réponse retenue (résumé)** — `extract()` transforme les clés d’un tableau en variables. Par exemple, la clé `message` devient `$message` dans la vue. `EXTR_SKIP` permet de préserver les variables qui existent déjà.
- **Réponse rejetée ou modifiée, avec la raison** — J’ai utilisé `extract($donnees)` dans ma méthode `vue()`, comme dans la fonction `vue()` de la séance 3.
- **Vérification effectuée** — En relisant le code, j’ai retrouvé `extract($donnees)` dans `src/helpers.php`. La vue `erreur.php` utilise bien `$code` et `$message`, qui correspondent aux clés du tableau transmis par le contrôleur.
- **Apprentissage** — Je comprends pourquoi les clés du tableau doivent correspondre aux noms des variables utilisées dans le gabarit.

### Échange n° 3

- **Partie / niveau** : Partie 4, niveau 2
- **Essai seul avant le prompt (durée, résultat)** : J’ai lancé `php tests/modeles.php` et PHP a signalé une erreur en essayant de supprimer le fichier temporaire.
- **Prompt envoyé** : J’ai envoyé la sortie du terminal qui affichait `unlink(): Resource temporarily unavailable` à la ligne 9 de `tests/modeles.php`.
- **Réponse retenue (résumé)** : Sous Windows, le fichier SQLite reste verrouillé tant que la connexion PDO est ouverte. Il faut appeler `Database::deconnexion()` avant `unlink()`.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune.
- **Vérification effectuée (documentation, test, relecture du code)** : J’ai relancé `php tests/modeles.php` deux fois. L’avertissement ne s’est plus affiché.
- **Apprentissage (une phrase, avec vos mots)** : Je dois fermer la connexion PDO avant de supprimer le fichier de la base SQLite temporaire.


## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
|Undefined type 'App\Core\Router'. | Namespace non déclarée|Déclaration du Namespace dans la partie 3 |Déclarer au préalable le namespace |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, prêts en retard
- **Démarche suivie** : `Pret::enRetard()` (requête préparée : prêts avec `date_retour_effective IS NULL` et `date_retour_prevue` antérieure à aujourd'hui, avec la référence et la désignation de l'équipement), route `GET /prets/retards`, méthode `PretController::retards()` qui appelle le modèle puis la vue `app/Views/retards.php`
- **Résultat** (captures dans `journal/seance-04/captures/`) : `GET /prets/retards` répond 200 et affiche le prêt de Hery (PC-014) ; une fois le prêt rendu, la page affiche « Aucun prêt en retard. » ; `php tests/modeles.php` : 14 vérifications réussies ; les 3 `grep` d'audit restent vides.
- **Limites constatées** : pas de lien vers cette page dans le menu, pas de nombre de jours de retard affiché, pas de possibilité de rendre le prêt directement depuis la liste.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle gère les données, la vue les affiche et le contrôleur traite les demandes de l’utilisateur.  

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

>  Seul le modèle accède à la base de données, et la vue reçoit du contrôleur les données à afficher.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique utilise le namespace et le nom d’une classe pour trouver et inclure son fichier lorsque PHP en a besoin. 

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Tester un modèle sans navigateur permet de vérifier directement l’accès aux données et les règles de gestion. 

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

>  Une méthode statique s’appelle sur la classe, comme `Equipement::tous()`, tandis qu’une méthode d’instance s’appelle sur un objet, comme `$requete->chemin()`.

**6. Deux limites de ce MVC fait maison**

> Ce MVC fait maison ne gère pas l’authentification et oblige à maintenir le routeur à la main.

---

## 9. Bilan

- **Une notion maintenant claire** : Le rôle de chaque partie du MVC, surtout la validation des prêts dans le modèle.
- **Une notion encore floue** : Le moment où PHP exécute la fonction de nettoyage à la fin d’un script.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : L’appel à `register_shutdown_function()` dans [`tests/modeles.php`, ligne 12](../../seance-04/tests/modeles.php#L12).
- **Part du travail assistée par l'IA** (estimation en %) : 15 %
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routage des requêtes vers les contrôleurs.
  2. La lecture des paramètres de l’URL et des champs des formulaires.
  3. Le rendu des vues HTML avec un gabarit commun.
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☑ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☑ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☑ |
| Écrire un test automatisé simple | ☐ | ☐ | ☑ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [OK] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [OK] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [OK] Numéro ETU renseigné en tête de journal
- [OK] Journal placé dans `journal/seance-04/` du dépôt public
- [OK] Captures dans `journal/seance-04/captures/`
- [OK] Sources placées dans `seance-04/`, commits poussés
- [OK] Tag `seance-04` créé et poussé
