# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** |3563 |
| **Nom et prénom** |RAHARISON Harena Nathanael Sylvano|
| **Date** | 22/12/2026 |
| **Durée réelle** | environ 2 h 25 (17h31 à 19h57, d'après les commits) |
| **Dépôt public** | https://github.com/NathaRHS/M1_repository |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | `4b2ebc9` : dernier commit de code, Partie 6 : défi A, thème sombre avec bouton de bascule (le tag `seance-01` désigne l'état exact du rendu) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☑ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☑ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☑ | ☐ | ☐ |
| Tests responsive | ☐ | ☑ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 17h31 à 17h57 (heures estimées d'après les commits) | 1 | Page `liste.html` complétée, 4 équipements (états Disponible, Prêté, En panne) | Valeur de `charset`, balise de navigation (`<nav>` et non `<div>`), validateur W3C hors ligne | Explication de l'IA, relecture du fichier, autre outil de vérification |
| 17h31 à 17h57 (heures estimées d'après les commits) | 2 | Formulaire de prêt dans `formulaire.html`, attributs complétés, `<select>` aligné sur la liste | Références du `<select>` différentes de la liste | Alignement sur les références de `liste.html` |
| 18h00 à 18h54 (heures estimées d'après les commits) | 3 | Navbar, conteneur et marges (`my-4`), tableau rayé avec pastilles, boutons « Voir », formulaire (`form-control`, `form-select`, dates en `col-md-6`), bouton principal, pied de page | Doc Bootstrap v6 au lieu de la 5.3 (navbar, bouton), `.btn` écrit avec un point, `row md` | Passage à la doc `/5.3/`, classes sans point, `row` avec des colonnes `col-md-6` |
| entre 19h04 et 19h51 (heures estimées d'après les commits) | 4 | Test responsive dans les outils de développement, 9 captures des 3 pages rangées dans `journal/seance-01/captures/` (liste et formulaire à 360, 768 et 1280 px ; détail à 360, 760 et 1200 px, avec le thème sombre) ; test du seuil de repli de la navbar | Aucun débordement du tableau à 360 px, donc rien à corriger ; les captures du détail ont été faites à 760 et 1200 px au lieu de 768 et 1280 px | Repli de la navbar constaté sous 992 px (`navbar-expand-lg`) |
| avant 19h51 (commit à 19h51) | 5 | Page `detail.html` : lien de retour, carte (`card`) avec titre, pastille d'état et bouton « Emprunter », historique des prêts en `list-group` | Premier jet sans classes Bootstrap, navbar avec un doublon « Nouveau prêt » et deux liens `active`, balise `<icon>` inexistante, puces écrites à la main | Corrections guidées par l'IA : carte, liste, un seul lien actif, vrai lien de retour |
| 19h51 à 19h57 (commit à 19h57) | 6 | Défi A : bouton « Thème » dans la navbar et script de bascule de `data-bs-theme` sur `<html>`, sur les 3 pages | Script placé dans `<head>` avant le bouton : `getElementById` ne trouvait rien | Script déplacé avant `</body>`, après celui de Bootstrap |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport est un balise pour renserigner les metadonnées concernant la taille de l'écran , on sépare thead et tbody du fait que thead c'est l'entete et tbody le corps.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

 Réponse : id correspond à l'id de la balise , il pourra être utilisé pour le css et le javascript il permet à la balise d'etre unique , et name permet de récupérer ce qu'il y a dans la balise   , c'est surtout name qui servira pour le php

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : c'est sous 992px que la navigation se replie , et c'est "navbar-expand-lg" qui commande , lg qui correspond au seuil de 992

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** : « La balise meta sert pour les metadonnées mais que met-on après meta-charset »
- **Réponse retenue** (résumé) : l'attribut indique l'encodage du fichier, la valeur standard est UTF-8.
- **Réponse rejetée ou modifiée**, avec la raison : aucune.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : encodage affiché dans la barre d'état de VS Code.
- **Apprentissage** utilité de meta charset 



### Échange n° 2

- **Partie / niveau** : 3, niveau 2
- **Essai seul avant le prompt** :
- **Prompt envoyé** : demandes de guidage sur la navbar, le conteneur et les marges, le tableau, le bouton « Voir », le formulaire, les dates, le bouton principal et le pied de page ; plusieurs fois « fais le toi ».
- **Réponse retenue** : classes Bootstrap 5.3 (`navbar`, `container my-4`, `table-striped table-hover`, `badge text-bg-*`, `btn btn-outline-primary btn-sm`, `form-control`, `form-select`, `row` et `col-md-6`, `btn btn-primary`, `text-body-secondary text-center border-top py-3`). Une partie du code a été écrite par l'IA à ma demande.
- **Réponse rejetée ou modifiée** : le code copié depuis la doc v6 a été rejeté car le projet utilise la 5.3.3.
- **Vérification effectuée** : doc officielle 5.3 et rendu dans le navigateur.
- **Apprentissage** :l'existence de plusieurs versions de bootstrap



## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Validateur W3C inaccessible | Service hors ligne après une intrusion signalée les 19 et 20/12/2026 | Relecture manuelle du HTML | Refaire la validation quand le service revient |
| Navbar et bouton sans effet | Code copié depuis la doc Bootstrap v6 (`md:navbar-expand`, `drawer`, `btn-solid theme-primary`) alors que le projet charge la 5.3.3 | Reprise du code de la doc `/5.3/` | Vérifier `/5.3/` dans l'URL de la doc |
| Bouton « Voir » sans style | Classe écrite `.btn` avec un point | `btn` sans point | En HTML on écrit la classe sans point, le point ne sert qu'en CSS |
| Attributs collés (`"form-control"name=`) | Espace oublié entre deux attributs | Ajout de l'espace | Relire les balises, utiliser le formatage de VS Code |
| Dates non côte à côte | `row md` avec les champs directement dans la ligne | `row` contenant deux `div col-md-6` | La `row` attend des colonnes, `md` ne s'utilise que dans `col-md-…` |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :A
- **Démarche suivie** : ajout de l'attribut `data-bs-theme="dark"` dans `<html>`, création du bouton dans toutes les pages pour modifier le thème, création d'un script js ecoutant le bouton et modifiant le thème
- **Résultat** (captures dans `journal/seance-01/captures/`) resultat_theme_clair.png et resultat_theme_sombre.png
- **Limites constatées** : quand on recharge de page, la couleur des autres pages repart à 0 aussi



## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**
- `<header>` : représente l'en-tête d'une page ou d'une section.
- `<nav>` : contient les liens de navigation.
- `<main>` : contient le contenu principal de la page.
- `<footer>` : représente le pied de page ou de section.


**2. Pourquoi associer `label` et champ avec `for` et `id` ?**
Pour relier le texte au champ de saisie. Quand on clique sur le texte, le champ est automatiquement sélectionné. 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**
À 500 px, la colonne prend toute la largeur. À 900 px, elle prend la moitié de la largeur. 

**4. Différence entre `container` et `container-fluid`**
Le container adapte sa largeur selon la taille de l’écran, tandis que le container-fluid prend toujours toute la largeur.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**


**6. Intérêt et coût d'un framework CSS**
Un framework CSS permet de gagner du temps et de créer plus facilement des pages responsives. Mais cela nécessite l'apprentissage css

---

## 7. Bilan

- **Une notion maintenant claire** : Bootstrap , c'était compris avant, mais là , je vois enfin l'intêret et la simplicité
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 10%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☑ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☑ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☑ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☑ | ☐ |
| Tests responsive | ☐ | ☐ | ☑ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ok] Pages validées sans erreur
- [ok] Numéro ETU renseigné en tête de journal
- [ok] Journal placé dans `journal/seance-01/` du dépôt public
- [ok] Captures dans `journal/seance-01/captures/` : liste et formulaire à 360, 768 et 1280 px ; détail à 360, 760 et 1200 px
- [ok] Sources placées dans `seance-01/`, commits poussés
- [ok] Tag `seance-01` créé et poussé
