# Base de données de GHD-HSP

Base `gdh_hsp` (MySQL / MariaDB, moteur InnoDB, `utf8mb4_unicode_ci`).
Scripts dans `database/`. Version décrite : branche `test`.

## 1. MCD et MLD

Le MCD / MLD validé par l'équipe :

![MCD / MLD GHD-HSP](img/mcd-mld.png)

Relations dérivées du script SQL (les colonnes sont détaillées au §3) :

```mermaid
erDiagram
    UTILISATEUR ||--o| ETUDIANT : "specialise"
    UTILISATEUR ||--o| MEDECIN : "specialise"
    UTILISATEUR ||--o| PARTENAIRE : "specialise"
    ETABLISSEMENT ||--o{ ETUDIANT : "etudie dans"
    ENTREPRISE ||--o{ PARTENAIRE : "travaille pour"
    MEDECIN }o--o{ ETABLISSEMENT : "ENSEIGNER"
    MEDECIN }o--o{ HOPITAL : "EXERCER"
    MEDECIN }o--o{ SPECIALITE : "POSSEDER"
    UTILISATEUR }o--o{ EVENEMENT : "ORGANISER"
    UTILISATEUR }o--o{ EVENEMENT : "S_INSCRIRE"
    UTILISATEUR ||--o{ OFFRE : "publie"
    UTILISATEUR ||--o{ CANDIDATURE : "depose"
    OFFRE ||--o{ CANDIDATURE : "recoit"
    UTILISATEUR ||--o{ DEMANDE_CONTACT : "envoie"
    CANAL_FORUM ||--o{ POST_FORUM : "contient"
    UTILISATEUR ||--o{ POST_FORUM : "ecrit"
    POST_FORUM ||--o{ REPONSE_FORUM : "recoit"
    UTILISATEUR ||--o{ REPONSE_FORUM : "ecrit"
    REPONSE_FORUM ||--o{ REPONSE_FORUM : "parent"
    UTILISATEUR ||--o{ REINITIALISATION_MOT_DE_PASSE : "demande"
```

## 2. Principe : un utilisateur + une table par rôle

`Utilisateur` contient ce qui est commun à tous (identité, mot de passe haché, rôle, statut).
Selon `role`, une ligne supplémentaire existe dans `Etudiant`, `Medecin` ou `Partenaire`
(relation 1-1 garantie par un `UNIQUE` sur `ref_utilisateur`). Le rôle `gestionnaire` n'a pas de table dédiée.

## 3. Tables principales

| Table | Clé primaire | Contenu essentiel |
|---|---|---|
| `Utilisateur` | `id_utilisateur` | `nom`, `prenom`, `email` (unique), `mot_de_passe` (hash), `role` (`etudiant`, `medecin`, `partenaire`, `gestionnaire`), `statut` (`en_attente`, `actif`, `bloque`), `date_creation` |
| `Etudiant` | `id_etudiant` | `formation`, `cv_etudiant` (facultatif) ; FK `ref_utilisateur`, `ref_etablissement` |
| `Medecin` | `id_medecin` | `numero_rpps` (unique) ; FK `ref_utilisateur` |
| `Partenaire` | `id_partenaire` | `poste` ; FK `ref_utilisateur`, `ref_entreprise` |
| `Etablissement` | `id_etablissement` | `nom_etablissement`, `adresse`, `site_web` (unique) |
| `Entreprise` | `id_entreprise` | `nom_entreprise`, `adresse`, `site_web` (unique) |
| `Hopital` | `id_hopital` | `nom_hopital`, `commune` (9 hôpitaux insérés par le script) |
| `Specialite` | `id_specialite` | `libelle_specialite` (unique, 20 insérées) |
| `Evenement` | `id_evenement` | `titre`, `description`, `type_evenement`, `adresse_lieu`, `element_requis`, `nombre_place`, `date_heure_evenement` |
| `Offre` | `id_offre` | `titre`, `description`, `missions`, `salaire`, `type_d_offre` (`stage`, `alternance`, `cdd`, `cdi`), `etat` (`ouverte`, `fermee`), `date_publication` ; FK `ref_utilisateur` |
| `Candidature` | `id_candidature` | `motivation`, `statut` (`en_attente`, `accepte`, `bloque`), `date_candidature` ; FK `ref_utilisateur`, `ref_offre` ; **unique (utilisateur, offre)** |
| `Demande_contact` | `id_demande` | `nom_expediteur`, `email_expediteur`, `sujet`, `message`, `date_d_envoi` ; FK `ref_utilisateur` |
| `Canal_forum` | `id_canal` | `nom_canal`, `acces` (voir §6) |
| `Post_forum` | `id_post` | `titre`, `contenu`, `date_heure_creation` ; FK `ref_canal`, `ref_utilisateur` |
| `Reponse_forum` | `id_reponse` | `contenu`, `date_heure_reponse` ; FK `ref_post`, `ref_utilisateur`, `ref_reponse_parent` (ajoutée par migration) |
| `reinitialisation_mot_de_passe` | `id` | jetons de réinitialisation (voir §5) |

## 4. Tables de jonction (relations N:N)

Clé primaire composée des deux clés étrangères ; suppression en cascade des deux côtés.

| Table | Relie | Sens |
|---|---|---|
| `Enseigner` | `Etablissement` ↔ `Medecin` | un médecin enseigne dans plusieurs établissements |
| `Exercer` | `Medecin` ↔ `Hopital` | un médecin exerce dans plusieurs hôpitaux |
| `Posseder` | `Medecin` ↔ `Specialite` | un médecin a plusieurs spécialités |
| `Organiser` | `Evenement` ↔ `Utilisateur` | plusieurs organisateurs par événement |
| `S_inscrire` | `Evenement` ↔ `Utilisateur` | inscriptions des participants |

## 5. Clés étrangères et règles de suppression

- Tout ce qui dépend d'un `Utilisateur` (`Etudiant`, `Medecin`, `Partenaire`, `Offre`, `Candidature`,
  `Demande_contact`, `Post_forum`, `Reponse_forum`, jonctions, jetons) est supprimé en **`ON DELETE CASCADE`** :
  supprimer un utilisateur efface ses données.
- `Etudiant → Etablissement` et `Partenaire → Entreprise` sont en **`ON DELETE RESTRICT`** : impossible de
  supprimer un établissement ou une entreprise encore utilisé.
- `Offre → Candidature`, `Post_forum → Reponse_forum`, `Canal_forum → Post_forum`, `Evenement → Organiser / S_inscrire` : cascade.

## 6. Nouvelles tables et migrations SQL

Le script principal ne suffit pas : **les trois scripts suivants doivent être joués ensuite, dans cet ordre**.

| Ordre | Fichier | Effet |
|---|---|---|
| 1 | `database_gdh operationnel.sql` | crée la base et les 20 tables, insère hôpitaux, spécialités et 3 canaux de forum |
| 2 | `reinitialisation_mot_de_passe.sql` | crée `reinitialisation_mot_de_passe` : `id`, `utilisateur_id` (FK, cascade), `token_hash` (CHAR(64), unique), `date_expiration`, `utilise_le`, `cree_le`. Script rejouable (`IF NOT EXISTS`) |
| 3 | `migration_forum_deux_espaces.sql` | `Canal_forum.acces` passe à `generale` / `professionnels` ; `medecins` devient `professionnels` ; les publications des canaux `etudiants` sont rattachées au canal 1 puis le canal est supprimé |
| 4 | `migration_forum_reponses_imbriquees.sql` | ajoute `Reponse_forum.ref_reponse_parent` (NULL = réponse directe), index et FK en cascade. **Non rejouable** (échoue si la colonne existe) |

Après les migrations, `Canal_forum` contient : `1 Général (generale)` et `2 Médecins (professionnels)`.

Remarques :
- Le fichier `database/migration.php` est vide : ne pas s'en servir.
- Les migrations écrivent les noms de table en minuscules (`canal_forum`) : sous Linux, activer
  `lower_case_table_names=1` avant de créer la base (voir README §5.3).
- Le commentaire de la migration 4 parle de la base `ghd_hsp2` : c'est un reste, la base s'appelle `gdh_hsp`.
- Le script principal crée `Utilisateur.statut` sans valeur par défaut : toujours fournir `actif`,
  `en_attente` ou `bloque` à l'insertion (le code PHP met `en_attente` à l'inscription).

## 7. Ajouter une migration

1. Créer `database/migration_<sujet>.sql`, avec en commentaire : le ticket, l'ordre d'exécution, si elle est rejouable.
2. Mettre à jour ce document (§6) et le README (§5.3).
3. Prévenir l'équipe : chacun doit la jouer sur sa base locale après `git pull`.
