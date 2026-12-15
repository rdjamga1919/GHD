# Recette fonctionnelle

**Version testée :** branche `test` intégrée (commit à indiquer : `________`)
**Environnement :** MAMP local, comptes fictifs
**Statuts autorisés :** Conforme · Non conforme · Partiel · Non testé

> **Règle :** un test reste « Non testé » tant qu'il n'a pas été exécuté. Compléter « Résultat obtenu » et « Statut » uniquement après exécution.

## Comptes fictifs utilisés

| Rôle | Identifiant fictif |
|---|---|
| Étudiant | `______` |
| Médecin | `______` |
| Partenaire | `______` |
| Gestionnaire | `______` |

## 1. Scénarios fonctionnels

| ID | Rôle | Prérequis | Action | Résultat attendu | Résultat obtenu | Statut |
|---|---|---|---|---|---|---|
| T01 | Visiteur | Compte étudiant actif | Se connecter avec e-mail et mot de passe valides | Connexion réussie, profil affiché | | Non testé |
| T02 | Visiteur | Compte existant | Se connecter avec un mauvais mot de passe | Message « Email ou mot de passe incorrect. », pas de connexion | | Non testé |
| T03 | Visiteur | Aucun | Créer un compte avec des données fictives | Compte créé, en attente de validation | | Non testé |
| T04 | Gestionnaire | Compte T03 en attente | Valider le compte depuis la gestion des utilisateurs | Statut « Actif », connexion possible | | Non testé |
| T05 | Étudiant | Connecté | Modifier son profil (ex. établissement) | Message de confirmation, profil mis à jour | | Non testé |
| T06 | Étudiant | Connecté | Rechercher un nom dans l'annuaire, puis filtrer par rôle | Liste filtrée, compteur cohérent | | Non testé |
| T07 | Étudiant | Une offre existe | Candidater à l'offre | Candidature visible dans « Mes candidatures » | | Non testé |
| T08 | Étudiant | Candidature T07 | Retirer la candidature | Confirmation demandée, candidature retirée | | Non testé |
| T09 | Étudiant | Un événement existe | S'inscrire à l'événement | Inscription confirmée | | Non testé |
| T10 | Partenaire | Connecté, candidature reçue | Accepter ou refuser la candidature | Statut modifié, visible côté étudiant | | Non testé |
| T11 | Médecin | Connecté | Créer un événement puis ouvrir ses participants | Événement listé, participants consultables | | Non testé |
| T12 | Étudiant | Connecté | Annuaire : boutons « Voir les entreprises » et « Voir les établissements » | Chaque liste s'ouvre, un résultat ouvre sa fiche | | Non testé |

## 2. Tests transversaux

| ID | Rôle | Prérequis | Action | Résultat attendu | Résultat obtenu | Statut |
|---|---|---|---|---|---|---|
| X01 | Étudiant | Connecté | Ouvrir directement `/GHD/public/admin/dashboard.php` | Accès refusé | | Non testé |
| X02 | Visiteur | Non connecté | Ouvrir directement `/GHD/public/profil.php` | Redirection vers la connexion | | Non testé |
| X03 | Étudiant | Connecté | Envoyer un formulaire invalide (champ vide, e-mail ou URL incorrects) | Message d'erreur, aucune création | | Non testé |
| X04 | Étudiant | Connecté | Envoyer un formulaire avec un jeton CSRF modifié (outils de développement) | Requête refusée, aucune action effectuée | | Non testé |
| X05 | Étudiant | Candidature d'un autre étudiant | Tenter de retirer cette candidature (changer l'identifiant dans la requête) | Action refusée | | Non testé |
| X06 | Partenaire | Offre d'une autre entreprise | Tenter de traiter une candidature qui ne concerne pas son entreprise | Action refusée | | Non testé |
| X07 | Médecin | Événement d'un autre organisateur | Ouvrir la liste de ses participants | Accès refusé | | Non testé |
| X08 | Visiteur | Aucun | Ouvrir la page Contact sans être connecté | À constater (la page semble réservée aux connectés) | | Non testé |

## 3. Anomalies constatées

| ID anomalie | Test | Description | Gravité | Transmise à Rosie |
|---|---|---|---|---|
| | | | | |

## 4. Synthèse

| Statut | Nombre |
|---|---|
| Conforme | 0 |
| Non conforme | 0 |
| Partiel | 0 |
| Non testé | 20 |

*Mettre à jour la synthèse après les tests.*