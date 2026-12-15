# Documentation du code avec phpDocumentor

La référence HTML des classes et méthodes de `src/` est générée avec
[phpDocumentor](https://docs.phpdoc.org/) (paquet Composer `phpdocumentor/shim`).

## Installation (une seule fois par développeur)

Prérequis : PHP 8.x, Composer, extension `mbstring` active.

```powershell
php -v
composer --version
php -m | findstr /i mbstring
```

Si le dépôt est récent, `composer.json` contient déjà phpDocumentor : un simple
`composer install` suffit. Sinon (première installation) :

```powershell
composer require --dev phpdocumentor/shim
```

Vérifier que le lanceur existe :

```powershell
dir vendor\bin\phpdoc*
```

## Générer la documentation

Depuis la racine du projet (là où se trouve `phpdoc.dist.xml`) :

```powershell
php vendor/bin/phpdoc
```

La configuration (`phpdoc.dist.xml`) analyse le dossier `src/`, exclut les
fichiers de configuration locaux (`Bdd.php`, `Mail.php`) et écrit le résultat
dans `docs/api/`. Les dossiers `docs/api/` et `.phpdoc/` ne sont pas
versionnés : chacun régénère la documentation en local.

Ouvrir ensuite `docs/api/index.html` dans un navigateur, puis aller dans
« Classes » > `InscriptionEvenementRepository` > `inscrire()`.

## Écrire un DocBlock

```php
/**
 * Résumé en une phrase.
 *
 * Règles métier et cas particuliers.
 *
 * @param int $idEvenement Identifiant de l'événement.
 *
 * @return string 'ok', 'complet' ou 'deja_inscrit'.
 *
 * @throws PDOException en cas d'erreur SQL.
 */
```

Règles du projet : ne pas modifier la logique, documenter les retours `null` /
`false`, ne documenter dans `@throws` que les exceptions réellement propagées,
vérifier que le DocBlock correspond à la signature.

## Fichiers documentés dans ce lot

- `src/repository/InscriptionEvenementRepository.php` (classe complète)
- `src/repository/UtilisateurRepository.php` (recherche par e-mail et jetons de réinitialisation)
- `src/bdd/Bdd.example.php` (modèle de `Bdd.php`, qui est local et non versionné)
- `src/service/MailService.php` (déjà documenté)

## Preuves

Captures à placer dans `docs/captures/phpdocumentor/` : le DocBlock de
`inscrire()` dans l'éditeur, puis la page HTML de la méthode.
