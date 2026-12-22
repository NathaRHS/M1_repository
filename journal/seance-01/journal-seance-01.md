# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** |3563 |
| **Nom et prénom** |RAHARISON Harena Nathanael Sylvano|
| **Date** | 22/12/2026 |
| **Durée réelle** | environ 1 h 25 pour l'instant (17h31 à 18h54, d'après les commits) |
| **Dépôt public** | https://github.com/NathaRHS/M1_repository |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | `642f039` (Partie 3 : pied de page discret, centré et séparé) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | là | ☐ |
| Formulaire HTML | ☐ | ☐ | là | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | là | ☐ |
| Grille Bootstrap | ☐ | là | ☐ | ☐ |
| Tests responsive | ☐ | là | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 17h31 à 17h57 (heures estimées d'après les commits) | 1 | Page `liste.html` complétée, 4 équipements (états Disponible, Prêté, En panne) | Valeur de `charset`, balise de navigation (`<nav>` et non `<div>`), validateur W3C hors ligne | Explication de l'IA, relecture du fichier, autre outil de vérification |
| 17h31 à 17h57 (heures estimées d'après les commits) | 2 | Formulaire de prêt dans `formulaire.html`, attributs complétés, `<select>` aligné sur la liste | Références du `<select>` différentes de la liste | Alignement sur les références de `liste.html` |
| 18h00 à 18h54 (heures estimées d'après les commits) | 3 | Navbar, conteneur et marges (`my-4`), tableau rayé avec pastilles, boutons « Voir », formulaire (`form-control`, `form-select`, dates en `col-md-6`), bouton principal, pied de page | Doc Bootstrap v6 au lieu de la 5.3 (navbar, bouton), `.btn` écrit avec un point, `row md` | Passage à la doc `/5.3/`, classes sans point, `row` avec des colonnes `col-md-6` |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport est un balise pour renserigner les metadonnées concernant la taille de l'écran , on sépare thead et tbody du fait que thead c'est l'entete et tbody le corps.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id correspond à l'id de la balise , il pourra être utilisé pour le css et le javascript il permet à la balise d'etre unique , et name permet de récupérer ce qu'il y a dans la balise   , c'est surtout name qui servira en partie 2

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : c'est sous 992px que la navigation se replie , et c'est "navbar-expand-lg" qui commande , lg qui correspond au seuil de 992

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1, niveau 1
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** : « je ne sais que mettre après meta charset »
- **Réponse retenue** (résumé) : l'attribut indique l'encodage du fichier, la valeur standard est UTF-8.
- **Réponse rejetée ou modifiée**, avec la raison : aucune.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : encodage affiché dans la barre d'état de VS Code.
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** : 1, niveau 1
- **Essai seul avant le prompt** :
- **Prompt envoyé** : relecture de `liste.html`, puis « c'est quoi cette balise » pour la navigation.
- **Réponse retenue** : remplacer le `<div>` de navigation par `<nav>`, ajouter les équipements manquants.
- **Réponse rejetée ou modifiée** : aucune.
- **Vérification effectuée** : relecture du fichier, validateur W3C indisponible (hors ligne).
- **Apprentissage** :

### Échange n° 3

- **Partie / niveau** : 1, niveau 1 (dépassement de la règle)
- **Essai seul avant le prompt** :
- **Prompt envoyé** : « pour moi change les trucs des trois autres équipements »
- **Réponse retenue** : l'IA a écrit les trois lignes du tableau (PC-002, CA-003, MI-004). Écrit par l'IA à ma demande.
- **Réponse rejetée ou modifiée** : aucune.
- **Vérification effectuée** : relecture de `liste.html`.
- **Apprentissage** :

### Échange n° 4

- **Partie / niveau** : 3, niveau 2
- **Essai seul avant le prompt** :
- **Prompt envoyé** : demandes de guidage sur la navbar, le conteneur et les marges, le tableau, le bouton « Voir », le formulaire, les dates, le bouton principal et le pied de page ; plusieurs fois « fais le toi ».
- **Réponse retenue** : classes Bootstrap 5.3 (`navbar`, `container my-4`, `table-striped table-hover`, `badge text-bg-*`, `btn btn-outline-primary btn-sm`, `form-control`, `form-select`, `row` et `col-md-6`, `btn btn-primary`, `text-body-secondary text-center border-top py-3`). Une partie du code a été écrite par l'IA à ma demande.
- **Réponse rejetée ou modifiée** : le code copié depuis la doc v6 a été rejeté car le projet utilise la 5.3.3.
- **Vérification effectuée** : doc officielle 5.3 et rendu dans le navigateur.
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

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

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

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

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
