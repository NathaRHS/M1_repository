# Journal de la séance 2 : PHP à l'ancienne et SQLite

|                               |                                          |
| ----------------------------- | ---------------------------------------- |
| **Numéro ETU**                | 3563                                     |
| **Nom et prénom**             | RAHARISON Harena Nathanael Sylvano       |
| **Date**                      | 22-12-2026                               |
| **Durée réelle**              | environ 2 h 30 de code (22h34 à 01h02) |
| **Dépôt public**              | https://github.com/NathaRHS/M1_repository |
| **Chemin de ce journal**      | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit**            | `7d0986f` le 23-12-2026 à 01h02 (Partie 7) |
| **Système et version de PHP** | Windows 11, PHP 8.3.31 (ZTS) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence                             | 1   | 2   | 3   | 4   |
| -------------------------------------- | --- | --- | --- | --- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐   | ☐   | ☑   | ☐   |
| Connexion et requêtes avec PDO         | ☐   | ☑   | ☐   | ☐   |
| Requêtes préparées                     | ☐   | ☐   | ☑   | ☐   |
| Traitement d'un formulaire POST        | ☐   | ☐   | ☑   | ☐   |
| Échappement et failles XSS             | ☐   | ☑   | ☐   | ☐   |

---

## 2. Journal des étapes

| Heure  | Partie | Actions réalisées                                                                                                                        | Difficulté rencontrée                                                                                                                | Solution trouvée                                                                     |
| ------ | ------ | ---------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ |
| ~23h07 | 1      | Schéma SQL (5 trous complétés), `inc/db.php` (`connecter()`, `e()`), `init.php` ; base créée avec 4 équipements                          | Méthode PDO inadaptée pour exécuter le script (`getAttribute` au lieu de `exec`), `fetch` au lieu de `fetchColumn`                   | Corrigé avec l'aide de l'IA, pour les explications des bonnes méthode à appeler                                                   |
| ~23h32 | 2      | `liste.php` alimentée par la base, pastille de couleur selon l'état (`if/elseif`), pages renommées en `.php`                             | `exec` au lieu de `query`, mauvaise clé `$equipements['etat']` au lieu de `$eq['etat']`, serveur lancé dans le mauvais dossier (404) | Corrigé après lecture doc php et l'aide de l'IA et serveur relancé depuis `seance-02`                  |
| ~23h57 | 3      | `formulaire.php` : 9 exigences (validation nom, e-mail, dates, équipement disponible), transaction, redirection                          | Erreur de casse sur `$eq['designation']`, balise `<script>` tronquée, page « not found » au premier test                             |                                        |
| ~00h12 | 4      | `detail.php` : requête préparée, 404, carte et historique des prêts liés à la base, redirection du formulaire vers `detail.php?id=`      | `$id` jamais converti en entier, requête non préparée, `404` sans code HTTP,                                                         | Corrigé en rajoutant **int()** pour permettre le casting                             |
| ~00h26 | 5      | `inc/header.php` et `inc/footer.php` ; titre et lien actif via `$titre` et `$page` ; inclus dans toutes les pages                        | Comprendre comment le `require` « voit » `$titre` et `$page`                                                                         | Explication reçue de l'IA : même portée de variables, `??` pour la valeur par défaut |
| ~00h40 | 6      | Champ de recherche `?q=` ; injection SQL reproduite (`' OR '1'='1`) puis corrigée par requête préparée ; XSS reproduite puis `e()` remis | Comprendre pourquoi l'apostrophe permet d'injecter du SQL                                                                            |
| ~01h02 | 7      | Défi D : tableau de bord sur `index.php` (nombre d'équipements par état, une seule requête `GROUP BY`)                                   | Requête sans la colonne `etat`, difficulté à devoir fermer et ouvrir php à chaque fois                                               | Requête corrigée, `echo` avec concaténation                                          |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> php init une première fois initialise la base et créée les tables , si elle est lancée une deuxième fois , elle ne recréera plus la base.
> PDO::ERRMODE_EXCEPTION : s'occupe de lancer une exception si une erreur sql se produit
> .sqlite n'est pas versionné car c'est un fichier sensible

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= >` est utilisé pour eviter d'ecrire echo et `<?php echo ... ?>` si on veut l'écrire , c'est une question de facilitation
> $eql['id'] n'est pas un **int** mais un **String** quand il vient de la base donc on fait le casting.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> ça réenregistrerait une deuxième fois sans redirection

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : environ 55 lignes (header - footer)
> include et require permettent d’inclure un fichier, mais si le fichier est introuvable, include affiche un avertissement et continue l’exécution, tandis que require arrête le programme.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non, la requête préparée à elle seule ne peut pas protéger seule l'application , chacune des solutions a sa part de responsabilité: requetes préparées pour éviter les injections sql et l'échappement pour les failles XSS.

---

## 3. Tests du formulaire (partie 3)

| Test                                                                             | Résultat observé                                                                                                                                                                                                                         | Conforme au cahier des charges ? |
| -------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------- |
| Formulaire vide                                                                  | Page réaffichée (HTTP 200), 4 messages : nom obligatoire, e-mail obligatoire, date de sortie obligatoire, date de retour obligatoire. Aucun enregistrement                                                                               | Oui                              |
| E-mail invalide                                                                  | Page réaffichée (200), message « L'adresse e-mail n'est pas valide. », les autres champs conservent leur valeur                                                                                                                          | Oui                              |
| Retour antérieur à la sortie                                                     | Page réaffichée (200), message « Le retour prévu ne peut pas être antérieur à la date de sortie. »                                                                                                                                       | Oui                              |
| Prêt valide : prêt enregistré, état de l'équipement modifié                      | Redirection HTTP 302 vers `detail.php?id=1` ; le prêt est ajouté (4 prêts au lieu de 3) et l'équipement 1 passe à « Prêté »                                                                                                              | Oui                              |
| Actualisation (F5) après enregistrement                                          | Après la redirection, la page affichée est `detail.php` (requête GET) : F5 la recharge simplement, sans créer de second prêt. Un renvoi du même POST est refusé (« Cet équipement n'est pas disponible. »), le nombre de prêts reste à 4 | Oui                              |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Envoi de l'id 2 (déjà prêté) : page réaffichée (200), message « Cet équipement n'est pas disponible. », aucun enregistrement. Id inexistant (99) : message « Cet équipement n'existe pas. »                                              | Oui                              |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :

  ```php
  $sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";
  ```

- **Recherche normale** (valeur saisie et résultat) : Raspberry , un seul produit , le Raspberry Pi 4 (RP-003) , une seule ligne dans le tableau.

  ![Recherche normale](captures/injection_recherche_normal.png)

- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :

```php
$sql =  "SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference"
```

> explications: à cause du fait qu'on ait concatené le "'" coupe la requete , et la suite est excecuté comme du dsl , ici , une nouvelle conidtion OR '1' ='1 (toujours vrai).

> 4 lignes affichées

![Injection SQL avant correction : les 4 équipements sont affichés](captures/injection_avant_correction.png)

- **Correction appliquée** (copiez la ligne de code) :

```php
$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');
$requete->execute([':q' => '%' . $q . '%']);
$equipements = $requete->fetchAll();
```

- **Résultat après correction** : "Aucun équipement"

  ![Injection SQL après correction](captures/injection_correction.png)

### Expérience B : faille XSS

- **Ligne de code sans échappement** :

```php
  <?= $pret['emprunteur'] ?> ·
```

- **Valeur enregistrée** : <script>alert('XSS')</script>
- **Comportement observé dans la page** : déclenchement de l'alerte à chaque fois que je veux voir le detail

  ![Alerte XSS affichée](captures/faille-xss.png)

- **Explication** : le javascript malveillant est executé , car il manque l'echappement
- **Correction appliquée et résultat** : ajout de l'echappement , appel de la fonction "e()" créé

  ![XSS après correction : le script s'affiche comme du texte](captures/faille-xss-correction.png)

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, niveau 1 (guidé)
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** : Demande d'aide sur `init.php` : quelle méthode PDO utiliser pour exécuter le contenu de `schema.sql` et compter les équipements.
- **Réponse retenue** (résumé) : Utiliser `$pdo->exec(...)` pour exécuter le script SQL (pas `getAttribute`) et `fetchColumn()` pour lire un seul nombre (pas `fetch()`).
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** : `php init.php` : message « Base créée : 4 équipements », puis relecture de la base.
- **Apprentissage** (une phrase, avec vos mots) : apprentissage sur les boonne méthode à appeler 

### Échange n° 2

- **Partie / niveau** : Partie 2, niveau 1 (guidé)
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** : Faute dans `liste.php` (`$pdo->exec(...)->fetchAll()`), question sur `query` et `exec`, sur `count()` pour tester un tableau vide, et demande d'une pastille de couleur selon l'état.
- **Réponse retenue** (résumé) : `query()` pour un SELECT et `exec()` pour écrire dans la base ; `count()` pour tester si le tableau est vide ; pastille de couleur choisie avec `if/elseif` (j'avais demandé `if/else` à la place de `match`).
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** : Rechargement de `liste.php` dans le navigateur avec les 4 équipements et leurs pastilles.
- **Apprentissage** (une phrase, avec vos mots) : il y a certaines fonctions à retenir et à ne pas mélanger , query pour un select , et exec pour les autres opérations


### Échange n° 3

- **Partie / niveau** : Partie 3, niveau 2 (semi-guidé)
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** : Explication demandée sur le fonctionnement d'une requête préparée, et vérification d'une erreur à la fin de `formulaire.php` (balise `<script>` tronquée).
- **Réponse retenue** (résumé) : Une requête préparée sépare le SQL (avec des marqueurs `:nom`) des valeurs, envoyées ensuite avec `execute`. La balise `src="https:` coupée a été remplacée par l'adresse complète de Bootstrap.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** : Recherche des balises tronquées dans les fichiers du dépôt, puis ouverture de la page.
- **Apprentissage** (une phrase, avec vos mots) : utilité des requêtes préparée et surtout leur intêret en terme de sécurité








### Échange n° 4

- **Partie / niveau** : Partie 7, niveau 3 (défi D)
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** : comment ecrire du html sans ouvrir et fermer la balise <?php ?>
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :

```php
<?php foreach ($equipements as $eq): ?>
    <tr>
        <td><?= e($eq['etat']) ?></td>
        <td><?= e($eq['nombre']) ?></td>
    </tr>
<?php endforeach; ?>
```

- **Vérification effectuée** : Page `index.php` testée : états Disponible 2, En panne 1, Prêté 1 (total 4).
- **Apprentissage** (une phrase, avec vos mots) : utilisation de la concatenation pour ecrure du htmld

### Échange n° 5

- **Partie / niveau** : Transversal (explications)
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** : Questions de compréhension : `strtotime`, `date()`, `??`, `include` contre `require`, et journal (sections 1 à 3 remplies par l'IA à partir de l'historique des commits et des tests).
- **Réponse retenue** (résumé) : `strtotime` convertit un texte de date en nombre, `date()` le met en forme ; remplissage du tableau des étapes (heures tirées des commits) et du tableau des tests du formulaire.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** : Relecture des tableaux et vérification des résultats de tests dans le navigateur lorsque c'est possible.
- **Apprentissage** (une phrase, avec vos mots) :



## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| ---------------------- | ------------- | ---------- | ---------------- |
| `Fatal error: Uncaught Error: Call to a member function fetchAll() on int` (`liste.php`, ligne du `$pdo->exec(...)->fetchAll()`) | `exec()` renvoie le nombre de lignes touchées (un entier), pas un résultat de requête | Utiliser `$pdo->query('SELECT ...')->fetchAll()` | `query()` pour lire avec un SELECT, `exec()` pour écrire (CREATE, INSERT, UPDATE) |
| `Warning: Undefined array key "Designation"` (`formulaire.php`, ligne de l'option du `<select>`) ; même type d'erreur pour la clé `"etat"` dans `liste.php` | La clé du tableau n'existe pas : la casse compte (`designation`), et j'avais utilisé le mauvais tableau (`$equipements` au lieu de `$eq`) | `$eq['designation']` et `$eq['etat']` | Relire les noms exacts des colonnes dans `schema.sql` et vérifier le nom de la variable du `foreach` |
| `404 Not Found` dans le navigateur, et dans le terminal : `[404]: GET /liste.php - No such file or directory` | Le serveur PHP avait été lancé depuis un autre dossier que `seance-02` | Relancer `php -S localhost:8000` depuis le dossier `seance-02` | Toujours vérifier le dossier courant du terminal avant `php -S` |
| `Declaration or statement expected.` signalé par VS Code (`detail.php`, fin du fichier, dans le `<script>`) ; le bouton de thème ne répondait plus | Balise `<script src="https:` tronquée : l'adresse de Bootstrap n'était pas complète, ce qui cassait le script qui suit | Remettre l'adresse complète `https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js` | Regarder le panneau Problèmes de VS Code avant de commiter, et relire les balises copiées |
| Pas de message d'erreur : `$id = $_GET['id']` utilisé tel quel dans la requête (`detail.php`) | La valeur de l'URL est du texte non contrôlé, utilisable pour une injection SQL | `$id = (int) ($_GET['id'] ?? 0)` et requête préparée avec `:id` | Toujours convertir les identifiants avec `(int)` et utiliser `prepare` + `execute` |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** :
- copie du code de connexion à la base et écriture de la requete sql
- insertion du header et footer
- creation du tableau , bouclage des résultats
- **Résultat** (captures dans `journal/seance-02/captures/defi_dashboard`) :
- **Limites constatées** : Pas de lien : on ne peut pas cliquer sur « Prêté » pour voir la liste des équipements de cet état

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET est utilisé pour récupérer , POST est utilisé surtout pour l'envoie de donnée dans un formulaire

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée évite les injections sql car la personne ne peut pas casser la chaine SQL via un input ou le lien

**3. Rôle de `htmlspecialchars`, et faille évitée**

> htmlspecialchars permet de convertir les caractères spéciaux HTML en texte pour éviter l’exécution de code malveillant et se protéger contre les failles XSS.

**4. Pourquoi rediriger après un POST réussi ?**

> parce que sinon ça réenregistrera à nouveau la requête

**5. Différence entre `include` et `require`**

> include et require permettent d’inclure un fichier, mais si le fichier est introuvable, include affiche un avertissement et continue l’exécution, tandis que require arrête le programme.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Dans formulaire.php, le traitement du POST, les requêtes SQL et le HTML sont dans le même fichier. il devrait y avoir une séparation de logique

---

## 9. Bilan

- **Une notion maintenant claire** : include et require
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :20%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence                             | 1   | 2   | 3   | 4   |
| -------------------------------------- | --- | --- | --- | --- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐   | ☐   | ☑   | ☐   |
| Connexion et requêtes avec PDO         | ☐   | ☐   | ☑   | ☐   |
| Requêtes préparées                     | ☐   | ☐   | ☑   | ☐   |
| Traitement d'un formulaire POST        | ☐   | ☐   | ☑   | ☐   |
| Échappement et failles XSS             | ☐   | ☐   | ☑   | ☐   |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
