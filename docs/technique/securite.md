# Sécurité de GHD-HSP

Ce document décrit ce que le code de la branche `test` fait **réellement**. Quand une protection n'existe pas
encore, c'est écrit (§10).

## 1. Rôles et permissions

Rôles : `etudiant`, `medecin`, `partenaire`, `gestionnaire` (colonne `Utilisateur.role`).
Statuts de compte : `en_attente` (après inscription), `actif`, `bloque`. **Seul un compte `actif` peut se connecter.**
Un gestionnaire valide, refuse, bloque ou débloque les comptes (`public/admin/GestionUtilisateurs.php`).

| Zone | Qui | Contrôle dans le code |
|---|---|---|
| Accueil, à propos, connexion, inscription, mot de passe oublié, liste des événements, entreprises, établissements | Tout visiteur | aucun |
| Annuaire, offres, forum, profils, contact, modification du profil | Tout utilisateur connecté et actif | `requireLogin()` (forum : `exigerConnexionForum()`) |
| Mes candidatures, postuler | `etudiant` | `requireRole('etudiant')` |
| Créer / modifier une offre, candidatures reçues | `partenaire` | `requireRole('partenaire')` |
| Enseigner dans un établissement | `medecin` | `requireRole('medecin')` |
| Créer / modifier / supprimer un événement | `medecin`, `partenaire`, organisateurs de l'événement | `evenement_droits.php`, contrôle 403 côté traitement |
| Liste des participants d'un événement | organisateur ou `gestionnaire` | `estOrganisateur()` / `isAdmin()` |
| Administration (utilisateurs, création de gestionnaire, établissements, sections du forum) | `gestionnaire` | `requireRole('gestionnaire')` |

Principe : **le contrôle est refait côté serveur** dans la page ET dans le traitement. Masquer un bouton
(menu, `peutCreerEvenement()`) n'est jamais une protection. L'utilisateur modifié est toujours celui de la session,
jamais un identifiant lu dans le formulaire.

## 2. Sessions

- Chaque page démarre la session PHP (`session_start()`). La session contient `utilisateur_id` et `role`.
- **Connexion** (`src/traitement/traitement_connexion.php`) : POST uniquement ; `password_verify` ; refus des comptes
  en attente ou bloqués ; puis `session_regenerate_id(true)` (contre la fixation de session) ; redirection 303.
- **À chaque page protégée**, `isLoggedIn()` relit l'utilisateur en base : un compte supprimé ou bloqué est
  déconnecté immédiatement, et le rôle est rafraîchi depuis la base.
- **Déconnexion** (`src/traitement/deconnexion.php`) : vide `$_SESSION`, expire le cookie, `session_destroy()`.
- Les messages à usage unique (`flash`, erreurs de formulaire) sont rangés en session puis supprimés après affichage.
- Les paramètres du cookie de session (`HttpOnly`, `Secure`, `SameSite`) ne sont pas fixés par le code :
  ce sont ceux de `php.ini` (voir §10).

## 3. Protection CSRF

Chaque formulaire POST contient un jeton secret aléatoire (`bin2hex(random_bytes(32))`) stocké en session ;
le traitement le compare avec `hash_equals()` (comparaison à temps constant) et refuse la requête si
il manque ou diffère.

Plusieurs jetons coexistent, un par domaine :

| Clé de session | Utilisée par |
|---|---|
| `csrf` | profils, offres, candidatures, événements, établissements, entreprises |
| `csrf_token` | mot de passe oublié / réinitialisation |
| `csrf_inscription` | inscription |
| `csrf_forum` | forum (`jetonCsrfForum()`) |
| `csrf_gestion_utilisateurs`, `csrf_creation_gestionnaire` | espace gestionnaire |

Le formulaire de contact utilise un jeton dérivé par HMAC (`contact_secret`). Pour un nouveau formulaire :
réutiliser le jeton du domaine, l'insérer en champ caché, le vérifier avant toute écriture.

## 4. Requêtes préparées (injection SQL)

Toutes les requêtes passent par PDO avec des paramètres nommés :

```php
$stmt = $this->connexionBdd->prepare('SELECT COUNT(*) FROM Utilisateur WHERE email = :email AND id_utilisateur <> :id');
$stmt->execute(['email' => $email, 'id' => $idUtilisateur]);
```

Les valeurs ne sont jamais concaténées dans le SQL. Le SQL ne se trouve que dans `src/repository/`.
`Bdd.php` active les exceptions PDO (`ERRMODE_EXCEPTION`) ; les erreurs détaillées vont dans `error_log`,
l'utilisateur voit un message générique. Contre le XSS, toute donnée affichée passe par `htmlspecialchars`.

## 5. Hachage des mots de passe

- Stockage : `password_hash($mdp, PASSWORD_DEFAULT)` (bcrypt actuellement), colonne `mot_de_passe VARCHAR(255)`.
  Aucun mot de passe en clair n'est stocké ni journalisé.
- Vérification : `password_verify()`.
- Règles : au moins 8 caractères (réinitialisation), au plus 72 octets (limite de bcrypt), sans caractère nul.
- Changer son adresse e-mail (identifiant de connexion) exige le mot de passe actuel.

## 6. Réinitialisation du mot de passe

Fichiers : `public/mot_de_passe_oublie.php`, `public/reinitialiser_mot_de_passe.php`,
`src/traitement/mot_de_passe_oublie_traitement.php`, `src/traitement/reinitialiser_mot_de_passe_traitement.php`,
table `reinitialisation_mot_de_passe`, `MailService`.

1. L'utilisateur saisit son e-mail (CSRF vérifié, format validé).
2. Un jeton aléatoire de 64 caractères hexadécimaux est créé (`random_bytes(32)`). **Seul son hachage SHA-256
   est stocké** : une fuite de la base ne permet pas d'utiliser les liens.
3. Les anciens jetons non utilisés de l'utilisateur sont invalidés ; le nouveau expire après **30 minutes**.
4. Le lien `…/public/reinitialiser_mot_de_passe.php?token=…` est envoyé par e-mail. Son début vient de la variable
   d'environnement `APP_BASE_URL` (défaut `http://localhost:8888/GHD`).
5. **Réponse neutre** : que l'adresse existe ou non, le message affiché est le même (pas de fuite sur les comptes existants).
6. Limite : 5 demandes par fenêtre de 15 minutes et par session.
7. Au clic : le jeton est contrôlé (forme, hachage trouvé, non utilisé, non expiré). Le nouveau mot de passe est
   validé (§5), haché et enregistré ; le jeton est marqué utilisé (`utilise_le`) dans une **transaction**
   (un jeton ne sert qu'une fois, même en cas de requêtes simultanées).
8. La session est vidée et régénérée (`session_regenerate_id(true)`), puis l'utilisateur est renvoyé vers la connexion.

## 7. Authentification en deux étapes (2FA)

**Non implémentée dans la version livrée.** Aucun code de double authentification (code à usage unique,
application d'authentification, code envoyé par e-mail) n'existe dans le dépôt, sur aucune branche.
La réinitialisation par lien envoyé par e-mail (§6) est une procédure de **récupération de compte**, pas une seconde étape de connexion.
Si la fonctionnalité est ajoutée plus tard, ce chapitre devra décrire : le facteur choisi, la table ou colonne
de stockage du secret, la durée de validité du code et la procédure de secours.

## 8. Protection des secrets (SMTP et base de données)

- Les identifiants sont dans des fichiers **locaux, ignorés par Git** (`.gitignore`) :
  `src/bdd/Bdd.php` (base) et `src/config/Mail.php` (SMTP : hôte, utilisateur, mot de passe).
- Le dépôt ne contient que les **modèles** `Bdd.example.php` et `Mail.example.php`, avec des valeurs d'exemple.
- `MailService` n'écrit jamais les identifiants SMTP à l'écran : les erreurs techniques vont dans `error_log`
  (`SMTPDebug = 0`) et l'appelant reçoit seulement `true` / `false`.
- `vendor/` n'est pas versionné.
- Règle d'équipe : ne jamais coller de mot de passe dans un ticket, une pull request, un message de commit
  ou la documentation. Si un secret a été versionné par erreur, le **changer** (le supprimer du dépôt ne suffit pas).

## 9. Autres protections en place

- Contact : 5 envois maximum par fenêtre de 10 minutes et par expéditeur (`contact_tentatives`).
- Inscription : mot de passe borné à 72 octets, compte créé `en_attente`.
- Identifiants passés dans l'URL (`id`) : validés par `filter_var(FILTER_VALIDATE_INT)` (forum : `lireIdForum()`).
- Pas de requête SQL ni d'erreur PHP affichée à l'utilisateur.

## 10. Limites connues (à traiter dans de futurs tickets)

- Pas de 2FA (§7).
- Pas de limitation des tentatives de connexion (force brute) ; la limite de la réinitialisation est liée à la session
  (un attaquant sans cookie la contourne), pas à l'adresse IP ni au compte.
- La demande de réinitialisation ne vérifie pas le statut : un compte `bloque` ou `en_attente` reçoit aussi un lien
  (il ne pourra toujours pas se connecter).
- Aucun e-mail de confirmation n'est envoyé après un changement de mot de passe.
- Cookie de session : `HttpOnly`, `Secure` et `SameSite` ne sont pas configurés dans le code.
- `PDO::ATTR_EMULATE_PREPARES` n'est pas désactivé : les requêtes restent paramétrées, mais l'émulation PDO est active par défaut.
- Plusieurs clés de jeton CSRF différentes : à unifier.
- Les pages `public/admin/gestion_evenements.php`, `gestion_forum.php`, `gestion_offres.php` sont vides et sans contrôle d'accès.
- Les traitements `src/traitement/admin/` autres que `Dashboard` et `GestionUtilisateurs` (création de gestionnaire, hôpitaux, détail utilisateur, offres, événements, forum)
  ne contiennent pas d'appel direct à `requireRole('gestionnaire')` : la protection repose sur la page qui les inclut. À vérifier avant toute modification.
