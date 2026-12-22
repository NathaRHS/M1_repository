# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | 3563 |
| **Système** (Windows, macOS, Linux et version) | Windows 11 Pro (10.0.26300) |
| **Méthode d'installation** | Archive officielle de PHP, dossier `C:\php` (option A de la préparation) |
| **Durée de l'installation** | |

## Résultats des tests

**Test 1, `php -v` :**

```
PHP 8.3.31 (cli) (built: May  5 2026 17:23:34) (ZTS Visual C++ 2019 x64)
Copyright (c) The PHP Group
Zend Engine v4.3.31, Copyright (c) Zend Technologies
```

**Test 2, extensions :**

```
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```
PHP 8.3.31 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui. `php -S localhost:8000` démarre, la page répond (code HTTP 200) et affiche « Bonjour depuis PHP 8.3.31 ».

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Aucune erreur lors des quatre tests | | |

## Usage de l'IA (si utilisée)

Aucun