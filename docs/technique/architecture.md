# Architecture technique de GHD-HSP

Application PHP 8 orientée objet **sans framework**. Chaque page est un fichier PHP de `public/` ;
elle appelle un traitement, des repositories (SQL) et des vues (HTML).
Version décrite : branche `test`.

## 1. Vue d'ensemble

```text
Navigateur ──► public/page.php ──► src/inclues/authentification.php  (qui est connecté ? quel rôle ?)
                    │
                    ├──► src/traitement/…      (valider un formulaire, décider)
                    │         └──► src/repository/…  (requêtes SQL, PDO)
                    │                   └──► src/modele/…  (objets métier)
                    └──► views/…               (HTML affiché)
```

Règle de l'équipe : **le SQL n'est écrit que dans les repositories**, le HTML que dans `public/` et `views/`.

## 2. Les dossiers

### `public/` : pages et ressources web
Une page = un fichier (`connexion.php`, `offres.php`, `forum.php`…). Une page :
démarre la session, vérifie les droits (`requireLogin()` / `requireRole()`), appelle un traitement,
puis inclut le layout et une vue. `public/admin/` contient les pages du gestionnaire.
`public/assets/css` (`variables`, `components`, `layout`, `pages`, `style`) et `public/assets/js/main.js`
sont les seules ressources servies telles quelles.

### `src/modele/` : modèles
Classes simples qui représentent une ligne de la base : propriétés privées, constructeur, getters/setters.
Exemples : `Utilisateur`, `Etudiant`, `Medecin`, `Partenaire`, `Offre`, `Candidature`, `Evenement`,
`PostForum`, `ReponseForum`, `CanalForum`, `Hopital`, `Specialite`, `Etablissement`, `Entreprise`, `DemandeContact`.
`Utilisateur` porte un `statut` (`en_attente`, `actif`, `bloque`) avec `estActif()`, `estEnAttente()`, `estBloque()`.

### `src/repository/` : repositories
Une classe par sujet (`UtilisateurRepository`, `OffreRepository`, `EvenementRepository`…).
Elle ouvre la connexion avec `(new Bdd())->getConnexionBdd()`, exécute des requêtes **préparées** PDO
et renvoie des objets du dossier `modele/` (méthode `hydrate`). Un repository peut recevoir un `PDO` en paramètre
(utile pour les tests). `AdminDashboardRepository` ne contient que des statistiques.

### `src/traitement/` : traitements
Reçoivent les formulaires (POST) : lecture des champs, validation, contrôle CSRF, appel du repository,
message flash, redirection. Sous-dossiers : `admin/` (espace gestionnaire), `forum/` (sections, publications, réponses).
Certains fichiers sont des pages-actions appelées directement par le formulaire (`traitement_connexion.php`),
d'autres sont inclus par une page (`traitement_modif_identite.php`).
`PHP CRUD/` est un ancien code non utilisé.

### `views/` : vues et layouts
- `views/layouts/header.php`, `navbar.php`, `footer.php` : coque commune de toutes les pages. `header.php` charge
  `views/includes/header.php` (menu construit à partir de `config/routes.php`, visibilité selon connecté / rôle),
  `page_context.php` (titre et page active selon le nom du fichier) et `breadcrumbs.php` (fil d'Ariane).
- `views/profils/`, `views/forum/`, `views/offres/`, `views/evenements/`, `views/contact/`, `views/admin/` :
  morceaux HTML d'un domaine. Une vue n'interroge pas la base : elle affiche des variables préparées en amont.
- `views/authentification/` : vue de la réinitialisation du mot de passe.

### `src/inclues/` et `src/service/` : services transversaux
| Fichier | Rôle |
|---|---|
| `src/bdd/Bdd.php` (copie locale de `Bdd.example.php`) | Connexion PDO (UTF-8, exceptions activées) |
| `src/inclues/authentification.php` | `isLoggedIn()`, `isAdmin()`, `hasRole()`, `requireLogin()`, `requireRole()` |
| `src/inclues/evenement_droits.php` | Qui peut créer / gérer un événement (affichage des boutons) |
| `src/traitement/forum/outils_forum.php` | URLs du forum, `echapper()`, jeton CSRF du forum, droits du forum |
| `src/service/MailService.php` | Envoi d'e-mails via PHPMailer ; ne lève jamais d'exception, renvoie `true/false` |
| `src/config/Mail.php` (copie locale de `Mail.example.php`) | Paramètres SMTP |
| `config/routes.php` | Liste unique des pages et de leurs URLs (`/GHD/public/...`) |

## 3. Le chemin d'une requête

1. Le navigateur demande `/GHD/public/une_page.php`.
2. La page démarre la session et inclut `authentification.php`. `requireLogin()` redirige vers
   `connexion.php` si personne n'est connecté ; `requireRole('x')` renvoie 403 sinon.
3. Si c'est un POST, le traitement contrôle le jeton CSRF, valide les champs, appelle le repository,
   puis range un message dans `$_SESSION['flash']` et redirige (motif Post/Redirect/Get).
4. Sinon, la page charge les données via les repositories.
5. La page inclut `views/layouts/header.php`, la vue du domaine, puis `views/layouts/footer.php`.
   Toutes les données affichées sont échappées avec `htmlspecialchars`.

## 4. Un parcours réel : modifier son profil

Cas : un étudiant connecté change son nom (`public/modifier_profil.php`).

1. **GET `modifier_profil.php`** : `requireLogin()` ; création de `$_SESSION['csrf']` si absent ;
   selon `$_SESSION['role']`, inclusion de `traitement_modif_etudiant.php` (données du profil, établissements),
   du header, de `views/profils/modification/etudiantViewModif.php` (qui inclut le formulaire d'identité
   `identiteViewModif.php`), du footer.
2. **POST** du formulaire d'identité (champ caché `action=modifier_identite` + `csrf`) vers la même page.
3. La page vérifie que le rôle est `etudiant`, `medecin` ou `partenaire`, puis appelle
   `modifierInformationsPersonnelles()` (`src/traitement/traitement_modif_identite.php`) avec **l'identifiant
   pris dans la session** (jamais dans le formulaire).
4. Cette fonction : contrôle le CSRF (`hash_equals`) → valide nom, prénom, e-mail → lit l'utilisateur avec
   `UtilisateurRepository::findById()` → si l'e-mail change, exige le mot de passe actuel (`password_verify`)
   et vérifie l'unicité (`emailExistePourAutreUtilisateur()`) → `modifierUtilisateur()` exécute
   `UPDATE Utilisateur SET nom, prenom, email WHERE id_utilisateur = :id` (requête préparée).
5. Elle renvoie `['succes', 'Vos informations personnelles ont été mises à jour.']`, rangé dans
   `$_SESSION['flash']`. La page redirige vers `modifier_profil.php` ; la vue affiche le message dans un bloc
   `alert` (échappé) et le retire de la session.

## 5. Conventions utiles
- Noms de fichiers en français ; dossier `inclues` (sic) : à respecter pour garder les `require` valides.
- Pas de namespace ni d'autoload : les fichiers sont chargés avec `require_once __DIR__ . '/…'`.
  Seul `vendor/autoload.php` (PHPMailer) est chargé, par `MailService`.
- Les redirections et liens utilisent des chemins absolus `/GHD/public/…` : l'application doit donc être servie
  sous le préfixe `/GHD/`.
- Les messages d'erreur techniques vont dans `error_log`, jamais à l'écran.

## 6. Points d'attention connus (à traiter dans de futurs tickets)
- Dossier `src/traitement/PHP CRUD/` (ancien code) et deux fichiers `views/admin/traitementDashboard.php`
  et `traitementDetailUtilisateur.php` placés dans `views/` alors que ce sont des traitements.
- Trois pages du gestionnaire (`gestion_evenements.php`, `gestion_forum.php`, `gestion_offres.php`) sont
  des fichiers quasi vides : elles n'ont donc aucune protection d'accès. Ajouter `requireRole('gestionnaire')`
  dès qu'on les remplit (voir [sécurité](securite.md)).
- `config/routes.php` contient le préfixe `/GHD` en dur.
