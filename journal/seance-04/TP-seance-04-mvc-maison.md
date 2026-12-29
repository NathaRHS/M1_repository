# Séance 4 : MVC fait maison

**Cours** : Harmonisation des compétences, Master 1 · **Durée** : 1 h 30 (cœur) + 1 h (extension) · **Fil rouge** : application de prêt de matériel

**Prérequis** : application de la séance 3 terminée (point d'entrée unique et routeur), tag `seance-03` poussé. Notions de classe, méthode et attribut en PHP (rappelées en partie 1).

---

## 1. Objectifs

À la fin de la séance, vous savez :

- répartir le code entre modèles (données et règles de gestion), vues (HTML) et contrôleurs (coordination) ;
- écrire des classes PHP rangées dans des espaces de noms et chargées par un chargeur automatique ;
- transformer le routeur en classe qui appelle une méthode de contrôleur ;
- tester un modèle sans navigateur ;
- énoncer les règles de dépendance entre modèle, vue et contrôleur, et vérifier qu'elles sont respectées.

**Livrables** : application réorganisée dans `seance-04/`, script `tests/modeles.php`, journal `journal-seance-04.md` rempli, tag `seance-04`.

---

## 2. Règles de travail

Dépôt, dossiers, journal et IA fonctionnent comme aux séances précédentes :

| Dossier | Contenu |
|---|---|
| `journal/seance-04/` | Journal Markdown de la séance et captures d'écran |
| `seance-04/` | Sources du projet pour la séance |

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

1. Copiez `seance-03/` en `seance-04/`. Le dossier `seance-03/` ne change plus.
2. Dans `seance-04/`, adoptez l'arborescence suivante. Les anciens fichiers `src/` et `templates/` disparaissent au fil des parties.

```
seance-04/
├── .gitignore
├── config/
│   ├── config.php
│   └── routes.php
├── app/
│   ├── autoload.php
│   ├── helpers.php
│   ├── Core/
│   │   ├── Database.php
│   │   ├── Request.php
│   │   ├── Router.php
│   │   └── Controller.php
│   ├── Models/
│   │   ├── Equipement.php
│   │   └── Pret.php
│   ├── Controllers/
│   │   ├── AccueilController.php
│   │   ├── EquipementController.php
│   │   └── PretController.php
│   └── Views/                 (anciens gabarits de `templates/`)
├── public/
│   └── index.php
├── tests/
│   └── modeles.php
├── data/
├── schema.sql
└── init.php
```

3. Copiez le journal dans `journal/seance-04/journal-seance-04.md` et renseignez votre **numéro ETU**.
4. Dans le journal, section 1, comparez les trois limites notées à la fin de la séance 3 avec la liste ci-dessus : lesquelles la séance va-t-elle traiter ?

### Rappel : le MVC en trois phrases

- Le **modèle** lit et écrit les données et applique les règles de gestion. Il ne connaît ni HTML ni requête HTTP.
- La **vue** affiche des données déjà prêtes. Elle ne contient aucun accès à la base.
- Le **contrôleur** reçoit la requête, appelle le modèle, choisit la vue et lui transmet les données.

---

# CŒUR DE SÉANCE (1 h 30)

## Partie 1 · Niveau 1, guidé : les modèles (25 min)

### Rappel

Une classe regroupe des fonctions (méthodes) qui travaillent sur le même sujet. Une méthode `static` s'appelle sur la classe (`Equipement::trouver(3)`), sans créer d'objet. L'**espace de noms** (`namespace`) évite les collisions de noms et correspond au dossier du fichier.

### 1.1 La connexion : `app/Core/Database.php`

Complétez les trous.

```php
<?php
namespace App\Core;

use PDO;

class Database
{
    private static ?PDO $pdo = null;

    public static function ___(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO('sqlite:' . DB_FILE);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
        }

        return self::$___;
    }
}
```

### 1.2 Le modèle `Equipement` (extrait)

```php
<?php
namespace App\___;

use App\Core\Database;

class Equipement
{
    public ___ function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->___();
    }
}
```

### 1.3 À écrire sans trous

Complétez `Equipement` avec les méthodes suivantes. Chacune contient la requête SQL correspondante et ne renvoie que des données.

| Méthode | Rôle | Retour |
|---|---|---|
| `tous(string $recherche = '')` | Liste triée par référence, filtrée par désignation si `$recherche` n'est pas vide (requête préparée) | tableau |
| `disponibles()` | Équipements à l'état « Disponible » | tableau |
| `estDisponible(int $id)` | Vérifie qu'un équipement est disponible | booléen |
| `decompte()` | Nombre d'équipements par état | tableau associatif état => nombre |

**Questions pour le journal** : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?

---

## Partie 2 · Niveau 1, guidé : chargeur automatique et point d'entrée (20 min)

### Rappel

Sans chargeur automatique, chaque classe demande un `require`. `spl_autoload_register` enregistre une fonction appelée par PHP quand une classe est utilisée sans avoir été chargée. Par convention, `App\Models\Pret` se trouve dans `app/Models/Pret.php`.

### 2.1 `app/autoload.php`

```php
<?php
spl_autoload_register(function (string $classe): void {
    $prefixe = '___\\';
    if (!str_starts_with($classe, $prefixe)) {
        return;
    }

    $chemin = __DIR__ . '/' . str_replace('\\', '___', substr($classe, strlen($prefixe))) . '.php';
    if (is_file($chemin)) {
        require $chemin;
    }
});
```

### 2.2 `public/index.php`

```php
<?php
require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';
require RACINE . '/app/helpers.php';

use App\Core\Request;
use App\Core\Router;

$routeur = new Router(require RACINE . '/config/routes.php');
$routeur->repartir(new ___());
```

### À faire

1. Compléter les trous et déplacer `config.php` dans `config/`.
2. Écrire un petit script `essai.php` à la racine qui appelle `Equipement::tous()` et affiche le résultat avec `print_r`. Le lancer avec `php essai.php` après `php init.php`. Supprimer ce script ensuite.

**Questions pour le journal** : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?

---

## Partie 3 · Niveau 2, semi-guidé : contrôleurs et routeur (40 min)

### Cahier des charges

| Classe | Rôle |
|---|---|
| `Request` | `methode()`, `chemin()` (sans paramètres ni barre finale), `get($cle)` et `post($cle)` qui renvoient une chaîne nettoyée par `trim` |
| `Router` | Reçoit la table des routes, trouve la route qui correspond, crée le contrôleur avec la requête et appelle sa méthode avec les paramètres capturés ; 404 et 405 comme à la séance 3 |
| `Controller` | Classe de base : requête en propriété protégée, méthodes `vue()`, `rediriger()`, `erreur()` |
| `AccueilController` | `index()` |
| `EquipementController` | `liste()`, `detail($id)` |
| `PretController` | `formulaire()`, `enregistrer()`, `retour($id)` |
| `Pret` (modèle) | `deEquipement($id)`, `valider($valeurs)` qui renvoie la liste des erreurs, `enregistrer($valeurs)` (insertion et changement d'état dans une transaction), `rendre($id)` |

### Exigences

1. `config/routes.php` contient la table des routes sous la forme `[méthode, motif, [Classe::class, 'méthode']]`.
2. Aucun contrôleur et aucune vue ne contient de requête SQL ni n'appelle `Database`.
3. Aucun modèle ne contient du HTML, ne lit `$_GET` ou `$_POST`, ne redirige.
4. La validation du formulaire est réalisée par `Pret::valider()`, pas par le contrôleur.
5. Les contrôleurs sont courts : lire la requête, appeler un modèle, choisir une vue ou une redirection.
6. Les vues sont déplacées dans `app/Views/` sans modification de leur contenu, sauf si le nom d'une variable change.
7. Les comportements de la séance 3 sont conservés : mêmes adresses, mêmes codes HTTP.

### À faire

1. Écrire les classes dans l'ordre : `Request`, `Controller`, `Router`, puis un contrôleur à la fois, en testant chaque route.
2. Supprimer `src/` et `templates/` quand toutes les routes fonctionnent.

**Questions pour le journal** : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?

---

# EXTENSION (1 h)

## Partie 4 · Niveau 2 : tester les modèles sans navigateur (20 min)

Dans `tests/modeles.php`, écrivez un script qui :

1. définit `DB_FILE` vers un fichier **temporaire** avant d'inclure la configuration (la vraie base ne doit jamais être touchée) ;
2. crée la base avec `schema.sql` ;
3. définit une fonction `verifier(bool $condition, string $message)` qui affiche `OK` ou `ÉCHEC` ;
4. vérifie au moins huit comportements : `tous` avec et sans recherche, `trouver` d'un identifiant existant et inexistant, `disponibles`, `valider` avec un cas valide, un e-mail invalide et un équipement déjà prêté, `enregistrer` suivi du changement d'état, `rendre` suivi du retour à « Disponible » ;
5. supprime la base temporaire et termine par un code de sortie non nul en cas d'échec.

Exécution : `php tests/modeles.php`.

**Question pour le journal** : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?

---

## Partie 5 · Niveau 2 : mesurer la séparation (15 min)

### Expérience A : modifier une règle de gestion

Nouvelle règle : un prêt ne peut pas dépasser **14 jours**.

1. Implémentez la règle.
2. Notez dans le journal le nombre de fichiers modifiés et lesquels.
3. Comparez avec l'effort qu'aurait demandé la même modification dans l'application de la séance 2 (une page par fichier).

### Expérience B : auditer les dépendances

Avec `grep`, vérifiez et notez les résultats :

```bash
grep -rn "Database" app/Controllers app/Views
grep -rnE "echo|<html|<div" app/Models
grep -rnE "\$_GET|\$_POST" app/Models app/Views
```

Chaque commande doit ne rien afficher. Si une ligne apparaît, corrigez-la.

---

## Partie 6 · Niveau 3, défis (25 min, un au choix)

| Défi | Consigne |
|---|---|
| A. Classe de validation | Extraire la validation dans une classe réutilisable `App\Core\Validateur` (règles `obligatoire`, `email`, `date`) utilisée par `Pret::valider()` |
| B. Prêts en retard | Ajouter `Pret::enRetard()` et une page `/prets/retards` qui liste les prêts non rendus dont la date de retour prévue est dépassée |
| C. Réponse JSON | Ajouter une méthode `json()` au contrôleur de base et une route `/api/equipements` qui renvoie la liste en JSON avec le bon en-tête |
| D. Interface de dépôt | Définir une interface `EquipementRepository`, une implémentation SQLite et une implémentation en mémoire pour les tests |

IA autorisée pour brouillonner, à condition de justifier chaque choix dans le journal.

---

## 4. Auto-évaluation (5 min, sans IA)

Répondez par écrit dans le journal, de mémoire :

1. Décrivez le rôle du modèle, de la vue et du contrôleur, avec une phrase chacun.
2. Citez deux règles de dépendance entre ces trois éléments.
3. Quel est le rôle du chargeur automatique et comment associe-t-il une classe à un fichier ?
4. Pourquoi tester un modèle sans passer par le navigateur ?
5. Quelle différence entre une méthode `static` et une méthode d'instance ? Où l'application en utilise-t-elle chacune ?
6. Citez deux limites de ce MVC fait maison (code à maintenir, fonctionnalités absentes...).

---

## 5. Critères de validation

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] Classes rangées par espace de noms et chargées automatiquement
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ ] La validation est dans le modèle `Pret`
- [ ] Mêmes adresses et mêmes codes HTTP qu'à la séance 3
- [ ] Au moins huit vérifications dans `tests/modeles.php`, toutes réussies
- [ ] Expériences A et B décrites dans le journal
- [ ] Journal rempli : étapes, journal IA, erreurs, tests, auto-évaluation
- [ ] Journal poussé dans `journal/seance-04/` du dépôt public, numéro ETU renseigné
- [ ] Tag `seance-04` créé et poussé

---

## Rendu : le tag de séance

En fin de séance, une fois tous les commits poussés :

```bash
git tag -a seance-04 -m "Rendu séance 4"
git push origin seance-04
```

Vérifiez sur GitHub (page *Tags*) que `seance-04` apparaît.

---

## 6. Avant la séance 5

- Rien à installer à ce stade, sauf Composer : consultez la page d'installation officielle (getcomposer.org) et vérifiez `composer --version` dans un terminal.
- Dans le journal, notez **trois éléments de code** que vous avez dû écrire à la main et qu'une bibliothèque pourrait fournir (routage, lecture de la requête, rendu des vues...). La séance 5 commence par ces constats.
