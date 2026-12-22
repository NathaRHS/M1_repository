# Préparation de la séance 2 : installer PHP

**Cours** : Harmonisation des compétences, Master 1 · **Durée** : 20 à 30 min · **À faire** : avant la séance 2, à la fin de la séance 1 ou à la maison

La séance 2 commence directement par du code PHP. Sans PHP installé et fonctionnel dans le terminal, la séance est perdue pour vous. Cette préparation est donc obligatoire.

## Objectif

Obtenir, sur votre ordinateur :

- **PHP 8.2 ou plus récent** (8.3 ou plus conseillé), utilisable en ligne de commande ;
- l'extension **PDO SQLite**, utilisée dès la séance 2 ;
- la preuve que tout fonctionne : `php -v` affiche une version, et le serveur intégré de PHP démarre.

Rien d'autre n'est à installer maintenant : ni Apache, ni MySQL, ni XAMPP. PostgreSQL et Docker arriveront aux séances 6 et 7, avec leurs propres consignes.

---

## 1. Choisir sa méthode selon le système

| Système | Méthode conseillée |
|---|---|
| Windows | Archive officielle de PHP (partie 2), ou WSL avec Ubuntu (partie 2, option B) |
| macOS | Homebrew (partie 3) |
| Linux | Gestionnaire de paquets de la distribution (partie 4) |

---

## 2. Windows

### Option A : archive officielle (recommandée)

**1. Installer les composants Microsoft.** PHP pour Windows a besoin du *Microsoft Visual C++ Redistributable* (version x64 la plus récente). Si l'installation a déjà été faite pour un autre logiciel, PHP fonctionnera. Sinon, le message `VCRUNTIME140.dll introuvable` apparaîtra au premier lancement : téléchargez alors le redistribuable sur le site de Microsoft (recherche : « Visual C++ Redistributable latest supported downloads »).

**2. Télécharger PHP.** Sur `https://windows.php.net/download/`, choisissez la version 8.3 ou plus récente, architecture **x64**, variante **Non Thread Safe**, format **Zip**.

**3. Extraire.** Créez le dossier `C:\php` et extrayez-y tout le contenu de l'archive : `php.exe` doit se trouver directement dans `C:\php`.

**4. Créer le fichier de configuration.** Dans `C:\php`, copiez `php.ini-development` et nommez la copie `php.ini`. Ouvrez-la dans un éditeur de texte et retirez le point-virgule en début de ligne pour ces extensions :

```ini
extension=mbstring
extension=pdo_sqlite
extension=sqlite3
```

Vérifiez aussi que la ligne `extension_dir = "ext"` est active (sans point-virgule).

**5. Ajouter PHP au PATH.**
1. Touche Windows, tapez « variables d'environnement », ouvrez « Modifier les variables d'environnement pour votre compte ».
2. Sélectionnez `Path`, puis « Modifier », « Nouveau ».
3. Saisissez `C:\php`, validez toutes les fenêtres.

**6. Rouvrir le terminal.** Fermez toutes les fenêtres PowerShell ou Invite de commandes, puis ouvrez-en une nouvelle. Un terminal déjà ouvert ne voit pas le nouveau PATH.

Passez ensuite à la partie 5 (vérification).

### Option B : WSL avec Ubuntu

Convient si vous êtes déjà à l'aise avec WSL. Dans PowerShell en administrateur : `wsl --install`, redémarrage, puis suivre la **partie 4 (Linux, Ubuntu)** dans le terminal Ubuntu. Les fichiers du projet doivent alors se trouver dans le système de fichiers Linux (`~/projets`), pas dans `/mnt/c`.

---

## 3. macOS

PHP n'est plus fourni avec macOS. Passez par Homebrew.

**1. Installer Homebrew** (si `brew --version` ne répond pas) en suivant la commande unique donnée sur `https://brew.sh`. À la fin, Homebrew affiche deux ou trois commandes à exécuter pour s'ajouter au PATH : copiez-les telles quelles.

**2. Installer PHP :**

```bash
brew install php
```

**3. Rouvrir le terminal**, puis passer à la partie 5.

L'extension PDO SQLite est incluse dans la version Homebrew.

---

## 4. Linux

### Ubuntu et Debian (et dérivés : Mint, Pop!_OS, WSL Ubuntu)

```bash
sudo apt update
sudo apt install php-cli php-sqlite3 php-mbstring php-xml php-curl unzip
```

Vérifiez ensuite la version avec `php -v`. Si elle est inférieure à 8.2 (cas d'Ubuntu 22.04, qui fournit 8.1) :

- **Ubuntu** : ajoutez le dépôt de Ondřej Surý, puis installez une version précise :

```bash
sudo apt install software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install php8.3-cli php8.3-sqlite3 php8.3-mbstring php8.3-xml php8.3-curl
```

- **Debian** : suivre la procédure du dépôt `packages.sury.org` décrite sur le site de PHP/Sury, ou utiliser une distribution plus récente.

### Fedora

```bash
sudo dnf install php-cli php-pdo php-mbstring php-xml
```

### Arch Linux et dérivés

```bash
sudo pacman -S php php-sqlite
```

Puis, dans `/etc/php/php.ini`, retirez le point-virgule devant `extension=pdo_sqlite` et `extension=sqlite3`.

---

## 5. Vérification (obligatoire)

Ouvrez un **nouveau** terminal (PowerShell, Terminal ou Bash).

### Test 1 : la version

```bash
php -v
```

Résultat attendu : une première ligne de la forme `PHP 8.x.y (cli) ...`. Le numéro doit être **8.2 ou supérieur**.

### Test 2 : les extensions

macOS et Linux :

```bash
php -m | grep -i -E "pdo_sqlite|sqlite3|mbstring"
```

Windows (PowerShell) :

```powershell
php -m | Select-String -Pattern "pdo_sqlite|sqlite3|mbstring"
```

Résultat attendu : les trois noms `mbstring`, `pdo_sqlite` et `sqlite3` s'affichent.

### Test 3 : un script PHP avec une base SQLite

Créez un dossier `test-php` et, dedans, un fichier `test.php` :

```php
<?php
echo "PHP " . PHP_VERSION . " fonctionne" . PHP_EOL;

$pdo = new PDO('sqlite::memory:');
$pdo->exec('CREATE TABLE essai (id INTEGER PRIMARY KEY, nom TEXT)');
$pdo->exec("INSERT INTO essai (nom) VALUES ('Aina')");
$ligne = $pdo->query('SELECT nom FROM essai')->fetch(PDO::FETCH_ASSOC);
echo "SQLite OK : " . $ligne['nom'] . PHP_EOL;
```

Dans ce dossier :

```bash
php test.php
```

Résultat attendu : deux lignes, la version de PHP puis `SQLite OK : Aina`.

### Test 4 : le serveur intégré

Toujours dans `test-php`, créez `index.php` :

```php
<?php echo "<h1>Bonjour depuis PHP " . PHP_VERSION . "</h1>";
```

Puis :

```bash
php -S localhost:8000
```

Ouvrez `http://localhost:8000` dans le navigateur : le titre doit s'afficher. Arrêtez le serveur avec `Ctrl + C`.

---

## 6. Dépannage

| Symptôme | Cause probable | Action |
|---|---|---|
| `php` n'est pas reconnu (Windows) | PATH non modifié, ou terminal ouvert avant la modification | Vérifier `C:\php` dans le PATH, rouvrir le terminal |
| `command not found: php` (macOS) | Commandes de fin d'installation de Homebrew non appliquées | Relire le message final de Homebrew, rouvrir le terminal |
| `VCRUNTIME140.dll` introuvable (Windows) | Redistribuable Visual C++ absent | L'installer (étape 1 de la partie 2) |
| `could not find driver` au test 3 | Extension `pdo_sqlite` non activée | Windows : lignes `extension=` dans `php.ini` ; Linux : paquet `php-sqlite3` |
| Modifications de `php.ini` sans effet | Fichier chargé différent de celui édité | `php --ini` indique le fichier réellement chargé |
| Version de PHP inférieure à 8.2 | Dépôts de la distribution anciens | Dépôt complémentaire (partie 4) ou autre méthode |
| `Failed to listen on localhost:8000` | Port déjà utilisé | Utiliser `php -S localhost:8080` |

En cas de blocage, **ne perdez pas plus de 30 minutes** : notez le message d'erreur exact dans votre compte rendu ci-dessous et arrivez avec lui à la séance 2.

---

## 7. Compte rendu à déposer

Copiez le modèle ci-dessous dans un fichier `journal/seance-01/preparation-php.md` de votre dépôt public, complétez-le, puis faites un commit. Le numéro ETU est obligatoire.

```markdown
# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | |
| **Système** (Windows, macOS, Linux et version) | |
| **Méthode d'installation** | |
| **Durée de l'installation** | |

## Résultats des tests

**Test 1, `php -v` :**

(coller la sortie)

**Test 2, extensions :**

(coller la sortie)

**Test 3, `php test.php` :**

(coller la sortie)

**Test 4, serveur intégré** (fonctionne : oui ou non) :

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| | | |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée :
```
