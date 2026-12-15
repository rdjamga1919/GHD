# GHD-HSP

Plateforme web du groupe hospitalier GHD, réalisée en équipe dans le cadre du BTS SIO SLAM.
Code : PHP 8 orienté objet, PDO / MySQL (MariaDB), HTML / CSS / JavaScript, PHPMailer.

> Documentation technique détaillée : [architecture](docs/technique/architecture.md) ·
> [base de données](docs/technique/base-de-donnees.md) · [sécurité](docs/technique/securite.md)

## 1. Contexte et objectifs

Le groupe GHD réunit 9 hôpitaux. GHD-HSP est son réseau professionnel interne : il met en relation
les médecins, les étudiants en santé et les entreprises partenaires.

Objectifs de l'application :

- centraliser les profils des acteurs du groupe (annuaire) ;
- faciliter la recherche de stages et d'alternances (offres et candidatures) ;
- organiser des événements (conférences, ateliers) avec inscriptions ;
- offrir un espace d'échange (forum) ;
- garder le contrôle des comptes : chaque inscription est validée par un gestionnaire.

## 2. Les quatre rôles

| Rôle (`Utilisateur.role`) | Qui | Ce qu'il peut faire |
|---|---|---|
| `etudiant` | Étudiant rattaché à un établissement | Profil, annuaire, offres, candidatures, inscription aux événements, forum |
| `medecin` | Médecin (n° RPPS) | Profil (hôpitaux, spécialités, enseignement), annuaire, organiser des événements, forum |
| `partenaire` | Représentant d'une entreprise | Profil, créer des offres, consulter les candidatures reçues, organiser des événements, forum |
| `gestionnaire` | Administrateur du groupe | Valider / refuser / bloquer des comptes, créer des gestionnaires, gérer hôpitaux, spécialités, établissements, modération du forum |

Le détail des droits est dans [securite.md](docs/technique/securite.md).

## 3. Fonctionnalités principales

- Inscription (compte « en attente »), connexion, déconnexion, mot de passe oublié par e-mail.
- Profils par rôle, modification du profil, profil public.
- Annuaire, établissements, entreprises.
- Offres (stage, alternance, CDD, CDI) et candidatures.
- Événements : création, modification, inscription, liste des participants.
- Forum : sections, publications, réponses imbriquées.
- Contact avec un utilisateur.
- Espace gestionnaire : gestion des utilisateurs, hôpitaux, spécialités.

## 4. Prérequis techniques

| Outil | Version testée | Remarque |
|---|---|---|
| PHP | 8.3 (8.x requis) | extensions `pdo_mysql`, `mbstring`, `openssl` |
| MySQL ou MariaDB | MariaDB 10.11 | MAMP, WAMP ou XAMPP conviennent |
| Composer | 2.x | installe PHPMailer |
| Git | 2.x | |
| Serveur SMTP de test (optionnel) | Mailpit ou MailHog | pour tester les e-mails sans rien envoyer |

## 5. Installation pas à pas

### 5.1 Cloner le projet

Le dossier **doit s'appeler `GHD`** : les liens de l'application commencent par `/GHD/public/`.

```bash
git clone https://github.com/rdjamga1919/GHD.git GHD
cd GHD
git checkout test        # branche d'intégration (main est en retard)
```

### 5.2 Installer les dépendances

```bash
composer install
```

`vendor/` n'est pas versionné : à refaire après chaque clonage, et après un `git pull`
qui modifie `composer.lock`.

### 5.3 Créer la base de données

Les scripts sont dans `database/`. **Ils s'exécutent dans cet ordre**, une seule fois chacun
(le nom du premier fichier contient une espace : gardez les guillemets).

```bash
# 1. Schéma complet + données de référence (crée la base gdh_hsp)
mysql -u VOTRE_UTILISATEUR -p < "database/database_gdh operationnel.sql"

# 2. Table des jetons de réinitialisation du mot de passe
mysql -u VOTRE_UTILISATEUR -p gdh_hsp < database/reinitialisation_mot_de_passe.sql

# 3. Forum : deux espaces (général / professionnels)
mysql -u VOTRE_UTILISATEUR -p gdh_hsp < database/migration_forum_deux_espaces.sql

# 4. Forum : réponses imbriquées
mysql -u VOTRE_UTILISATEUR -p gdh_hsp < database/migration_forum_reponses_imbriquees.sql
```

Avec phpMyAdmin : onglet « Importer », mêmes fichiers, même ordre (pour 2 à 4, sélectionner d'abord la base `gdh_hsp`).

Sous Linux, MySQL est sensible à la casse des noms de table ; les migrations écrivent
`canal_forum` alors que le schéma crée `Canal_forum`. Ajoutez `lower_case_table_names=1`
dans la configuration du serveur MySQL **avant** de créer la base (c'est déjà le comportement de Windows ; macOS ignore la casse par défaut).

### 5.4 Configurer la connexion à la base

```bash
cp src/bdd/Bdd.example.php src/bdd/Bdd.php
```

Ouvrez `src/bdd/Bdd.php` et remplacez les 4 valeurs d'exemple (`$identifiant`, `$motDePasse`,
`$nomBdd`, `$host`) par celles de votre machine. Le nom de base est `gdh_hsp`.
Si MySQL n'est pas sur le port 3306 (par exemple 8889 avec MAMP), ajoutez le port dans la chaîne de connexion :
`"mysql:host=" . $this->host . ";port=8889;dbname=" . $this->nomBdd . ";charset=utf8mb4"`.

`Bdd.php` est ignoré par Git : **ne le commitez jamais**.

### 5.5 Configurer l'envoi d'e-mails (SMTP)

```bash
cp src/config/Mail.example.php src/config/Mail.php
```

Par défaut, `Mail.php` vise un serveur de test local sur `localhost:1025` (Mailpit / MailHog),
sans authentification : les e-mails ne quittent pas votre machine.
Pour un vrai SMTP, modifiez `host`, `port`, `encryption` (`tls` ou `ssl`), `auth`, `username`,
`password`, `from_address`. `Mail.php` est lui aussi ignoré par Git.

Test en ligne de commande (serveur SMTP de test démarré) :

```bash
php tests/mail_test.php adresse@exemple.com
```

Les liens de réinitialisation sont construits avec la variable d'environnement `APP_BASE_URL`
(valeur par défaut : `http://localhost:8888/GHD`). Adaptez-la si vous utilisez un autre port.

### 5.6 Créer le premier gestionnaire

Une inscription crée un compte « en attente » qu'un gestionnaire doit valider, et seul un gestionnaire
peut créer un autre gestionnaire. Le tout premier se crée donc à la main :

```bash
php -r "echo password_hash('CHOISISSEZ_UN_MOT_DE_PASSE', PASSWORD_DEFAULT), PHP_EOL;"
```

Copiez le hash affiché, puis dans MySQL :

```sql
USE gdh_hsp;
INSERT INTO Utilisateur (nom, prenom, email, mot_de_passe, role, statut)
VALUES ('Admin', 'Premier', 'admin@exemple.test', 'COLLEZ_LE_HASH_ICI', 'gestionnaire', 'actif');
```

Le `statut` doit être `actif` : un compte sans statut ne peut pas se connecter.

### 5.7 Démarrer l'application

**Avec MAMP / WAMP / XAMPP** : placez le dossier `GHD` dans `htdocs` (ou `www`), démarrez Apache et MySQL.

**Avec le serveur intégré de PHP** : lancez la commande depuis le dossier **parent** de `GHD` :

```bash
cd ..
php -S localhost:8888
```

### 5.8 Accéder au site

- Accueil : <http://localhost:8888/GHD/public/index.php>
- Connexion : <http://localhost:8888/GHD/public/connexion.php>
- Espace gestionnaire : <http://localhost:8888/GHD/public/admin/dashboard.php>

(Avec Apache/MAMP, adaptez le port : 80 ou 8888 selon votre installation.)

## 6. Arborescence

```text
GHD/
├── README.md
├── composer.json / composer.lock      Dépendances (PHPMailer)
├── config/
│   └── routes.php                     Liste des pages (liens du menu)
├── database/                          Scripts SQL (schéma + migrations)
├── docs/
│   ├── audit_layout_global.md
│   └── technique/                     Documentation technique (+ img/)
├── public/                            Pages ouvertes par le navigateur
│   ├── *.php                          Une page = un fichier
│   ├── admin/                         Pages du gestionnaire
│   └── assets/css, assets/js          Styles et JavaScript
├── src/
│   ├── bdd/Bdd.example.php            Modèle de connexion (copier en Bdd.php)
│   ├── config/Mail.example.php        Modèle SMTP (copier en Mail.php)
│   ├── inclues/                       Fonctions d'accès (authentification, droits)
│   ├── modele/                        Classes métier (Utilisateur, Offre…)
│   ├── repository/                    Requêtes SQL (une classe par table/sujet)
│   ├── service/MailService.php        Envoi d'e-mails
│   └── traitement/                    Traitement des formulaires (+ admin/, forum/)
├── tests/                             Scripts de test
└── views/                             Morceaux HTML (layouts/, includes/, forum/, profils/…)
```

`vendor/` (Composer), `src/bdd/Bdd.php` et `src/config/Mail.php` n'apparaissent qu'après installation : ils ne sont pas versionnés.
Le dossier `src/traitement/PHP CRUD/` est un reste d'ancien code, non utilisé par le site.

## 7. Générer la documentation HTML du code

Le projet ne contient pas encore d'outil de génération configuré. Proposition avec
[phpDocumentor](https://phpdoc.org/) (non installé par le projet, **commande non testée par l'équipe**) :

```bash
# après avoir téléchargé phpDocumentor.phar depuis https://phpdoc.org/
php phpDocumentor.phar run -d src -t docs/api
```

Ouvrez ensuite `docs/api/index.html`. Ne versionnez pas `docs/api/` (fichiers générés).

## 8. Tests

- `php tests/mail_test.php adresse@exemple.com` : test manuel de l'envoi d'e-mails.
- `php tests/forum_publications_test.php` : tests du forum (SQLite en mémoire). Nécessite `src/bdd/Bdd.php`
  (chargé par les repositories). **À corriger** : lancé sur `test`, le scénario
  « Filtrage SQL + tri : gestionnaire » échoue (ticket à ouvrir).

## 9. Travailler en équipe

- `test` : branche d'intégration ; `main` : version stable (actuellement en retard sur `test`).
- Une branche par ticket (`feature/...`, `fix/...`, `docs/...`), fusionnée par pull request.
- Ne jamais versionner de mot de passe, d'identifiant ou de fichier `Bdd.php` / `Mail.php`.
