# Guide utilisateur GHD

Ce guide explique, pas à pas, comment utiliser l'application **GHD** (réseau hospitalo-universitaire). Il ne demande aucune connaissance technique.

> Les captures ont été réalisées sur la version intégrée (branche `test`) avec des comptes fictifs.

## Sommaire

1. [Les rôles](#1-les-rôles)
2. [Visiteur](#2-visiteur)
3. [Étudiant](#3-étudiant)
4. [Médecin](#4-médecin)
5. [Partenaire](#5-partenaire)
6. [Gestionnaire](#6-gestionnaire)

## 1. Les rôles

| Rôle | À quoi sert-il ? |
|---|---|
| Visiteur | Personne non connectée : peut voir l'accueil, créer un compte et se connecter. |
| Étudiant | Consulte l'annuaire, les offres et les événements, candidate, participe au forum. |
| Médecin | Gère son profil, consulte l'annuaire, organise des événements, participe au forum. |
| Partenaire | Représente une entreprise : publie des offres, traite les candidatures, crée des événements. |
| Gestionnaire | Administre l'application : valide les comptes, gère les utilisateurs, les entreprises et les établissements. |

Le menu en haut de page change selon le rôle : on n'y voit que les pages auxquelles on a droit.

---

## 2. Visiteur

### 2.1 Accéder à l'accueil
**Objectif :** découvrir l'application.
**Étapes :** ouvrir l'adresse de l'application ; la page d'accueil s'affiche.
![Page d'accueil](../captures/utilisateur/01-accueil.png)
**Résultat attendu :** l'accueil s'affiche, le menu propose « Connexion » et « Inscription ».

### 2.2 Créer un compte
**Objectif :** demander l'accès à l'application.
**Étapes :**
1. Cliquer sur « Inscription » dans le menu.
2. Choisir son profil et remplir le formulaire (les champs obligatoires doivent être complétés).
3. Valider.

![Formulaire d'inscription](../captures/utilisateur/02-inscription.png)
**Résultat attendu :** le compte est créé et doit être **validé par un gestionnaire** avant de pouvoir se connecter.

### 2.3 Se connecter
**Étapes :** « Connexion » → saisir l'e-mail et le mot de passe → valider.
![Connexion](../captures/utilisateur/03-connexion.png)
**Résultat attendu :** la page de profil s'ouvre. En cas d'erreur, le message « Email ou mot de passe incorrect. » s'affiche.

### 2.4 Réinitialiser son mot de passe
**Étapes :** sur la page de connexion, cliquer sur le lien « Mot de passe oublié », saisir son e-mail, puis suivre le lien reçu.
**Résultat attendu :** un nouveau mot de passe peut être défini.

### 2.5 Contacter l'assistance
La page « Contact » est réservée aux utilisateurs connectés. *(à confirmer lors des tests, voir le dossier de recette.)*

---

## 3. Étudiant

### 3.1 Consulter et modifier son profil
**Étapes :** menu « Mon profil » → bouton « Modifier mon profil » → modifier les champs → enregistrer.
![Profil étudiant](../captures/utilisateur/04-profil-etudiant.png)
**Résultat attendu :** un message de confirmation s'affiche et le profil reflète les changements.

### 3.2 Renseigner son établissement
**Étapes :** dans « Modifier mon profil », choisir son établissement dans la liste « Mon établissement », puis enregistrer.
**Résultat attendu :** l'établissement apparaît sur le profil.

### 3.3 Demander l'ajout d'un établissement
Si votre établissement n'est pas dans la liste, utiliser la page de demande de structure (lien proposé depuis le profil), renseigner le nom, l'adresse et le site web.
**Résultat attendu :** la demande est transmise au gestionnaire, qui l'accepte ou la refuse.

### 3.4 Consulter l'annuaire
**Étapes :** menu « Annuaire » → saisir un nom ou choisir un profil → « Rechercher ». Cliquer sur un nom pour ouvrir son profil public. Les boutons « Voir les entreprises » et « Voir les établissements » ouvrent les deux autres annuaires.
![Annuaire](../captures/utilisateur/05-annuaire.png)
**Résultat attendu :** la liste est filtrée ; « Réinitialiser » la remet à zéro.

### 3.5 Contacter un utilisateur
**Étapes :** ouvrir le profil public d'une personne → bouton de contact → écrire le message → envoyer.
**Résultat attendu :** un message confirme l'envoi.

### 3.6 Consulter une offre et candidater
**Étapes :**
1. Menu « Offres » → ouvrir une offre.
2. Cliquer sur « Postuler » → rédiger le message de motivation → envoyer.

![Candidature](../captures/utilisateur/06-candidature.png)
**Résultat attendu :** la candidature apparaît dans « Mes candidatures ».

### 3.7 Retirer une candidature
**Étapes :** menu « Mes candidatures » → « Retirer » sur la candidature → confirmer dans la fenêtre.
**Résultat attendu :** la candidature n'est plus active ; l'action est définitive.

### 3.8 S'inscrire à un événement
**Étapes :** menu « Événements » → ouvrir un événement → bouton d'inscription.
![Événement](../captures/utilisateur/07-evenement.png)
**Résultat attendu :** l'inscription est confirmée.

### 3.9 Participer au forum
**Étapes :** menu « Forum » → ouvrir une section → lire, répondre ou créer une publication.
**Résultat attendu :** la publication ou la réponse apparaît dans la section.

---

## 4. Médecin

### 4.1 Consulter et modifier son profil
Menu « Mon profil » → « Modifier mon profil ». Le profil présente notamment les spécialités et les hôpitaux.
![Profil médecin](../captures/utilisateur/08-profil-medecin.png)

### 4.2 Consulter l'annuaire
Même fonctionnement que pour l'étudiant (voir 3.4).

### 4.3 Créer un événement
**Étapes :** menu « Événements » → « Créer un événement » → remplir le formulaire → enregistrer.
**Résultat attendu :** l'événement apparaît dans la liste.

### 4.4 Consulter les participants
**Étapes :** ouvrir l'événement que l'on organise → « Participants ».
**Résultat attendu :** la liste des inscrits s'affiche (réservée à l'organisateur et au gestionnaire).

### 4.5 Participer au forum
Voir 3.9.

---

## 5. Partenaire

### 5.1 Modifier son profil
Menu « Mon profil » → « Modifier mon profil ».

### 5.2 Renseigner son entreprise
**Étapes :** sur le profil, bloc « Mon entreprise » ; ouvrir la liste des entreprises, ouvrir la fiche voulue et cliquer sur « C'est mon entreprise ». Si elle n'existe pas, utiliser « Ajouter une entreprise » (le site web ne doit pas déjà être enregistré).
![Mon entreprise](../captures/utilisateur/09-profil-partenaire.png)
**Résultat attendu :** le profil affiche l'entreprise et le bouton « Voir mon entreprise ».

### 5.3 Publier une offre
**Étapes :** profil → « Créer une offre » → remplir → enregistrer.
**Résultat attendu :** l'offre apparaît dans « Offres ».

### 5.4 Consulter les candidatures reçues
Depuis une de vos offres, ouvrir « Candidatures reçues ».
![Candidatures reçues](../captures/utilisateur/10-candidatures-recues.png)

### 5.5 Accepter ou refuser une candidature
Dans « Candidatures reçues », choisir l'action sur la candidature concernée.
**Résultat attendu :** le statut change et l'étudiant le voit dans « Mes candidatures ».

### 5.6 Créer un événement
Voir 4.3.

---

## 6. Gestionnaire

### 6.1 Accéder au dashboard et consulter les statistiques
**Étapes :** menu « Administration ».
![Dashboard](../captures/utilisateur/11-dashboard.png)
**Résultat attendu :** des cartes affichent le nombre de comptes, d'inscriptions en attente, d'événements, d'hôpitaux, de spécialités, etc.

### 6.2 Valider un compte
**Étapes :** dashboard → « Gérer les utilisateurs » → repérer un compte « En attente » → « Valider » (ou « Refuser »).
![Gestion des utilisateurs](../captures/utilisateur/12-gestion-utilisateurs.png)
**Résultat attendu :** le compte devient « Actif » et son titulaire peut se connecter.

### 6.3 Gérer les utilisateurs
Depuis la même page : consulter une fiche, **bloquer** ou **débloquer** un compte.

### 6.4 Gérer les entreprises et les établissements
Les pages « Entreprises » et « Établissements » (accessibles depuis l'annuaire) permettent de consulter, rechercher et ajouter. Selon la version déployée, l'ajout est aussi proposé dans le dashboard (section « Référentiels »).

### 6.5 Traiter une demande de structure
Page « Demandes de structures » de l'administration : accepter ou refuser les demandes envoyées par les étudiants.