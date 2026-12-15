# Expérience utilisateur (UX/UI)

Ce document présente les choix d'ergonomie de l'application GHD. Chaque point est classé :

- **Relevé** : constaté dans le code de la branche `test` ;
- **À confirmer à l'écran** : à valider visuellement avant de l'affirmer.

Aucune affirmation d'accessibilité ou de responsive complet n'est faite tant que ce n'est pas vérifié.

## 1. Choix d'ergonomie

| Sujet | Observation | Statut |
|---|---|---|
| Organisation de la navigation | Un menu unique (« Menu ») liste Accueil, Annuaire, Offres, Événements, Forum, Mon profil, Déconnexion. | Relevé |
| Menu adapté au rôle | « Mes candidatures » n'apparaît que pour l'étudiant, « Administration » que pour le gestionnaire, « Connexion/Inscription » que pour le visiteur. | Relevé |
| Header et footer | Toutes les pages incluent le même header et footer (`views/layouts`). | Relevé |
| Boutons et cartes | Les pages utilisent les classes communes `btn`, `btn-secondary`, `card`. | Relevé ; rendu à confirmer à l'écran |
| Champs obligatoires | Les formulaires utilisent l'attribut `required` (entreprise, établissement…). Le marquage visuel (astérisque) est à vérifier. | Relevé / à confirmer |
| Messages de confirmation | Messages de succès après création d'entreprise, établissement, candidature… | Relevé |
| Messages d'erreur | Message de connexion volontairement générique : « Email ou mot de passe incorrect. » Erreurs de formulaires affichées en liste. | Relevé |
| Confirmation avant action définitive | Le retrait d'une candidature demande une confirmation. | Relevé |
| Fil d'Ariane et retour | Un composant de fil d'Ariane existe ; certaines pages ont un lien « Retour ». | Relevé ; couverture à confirmer |
| Recherche dans l'annuaire | Recherche par nom/prénom et filtre par rôle, bouton « Réinitialiser », compteur de résultats. | Relevé |
| Écrans mobiles | La balise `viewport` est présente. Le comportement réel sur mobile n'est pas vérifié. | À confirmer à l'écran |
| Lisibilité et contraste | Non mesuré. | À confirmer à l'écran |

## 2. Points positifs

1. **Navigation adaptée au rôle** : chacun ne voit que ce qui le concerne.
2. **Retours clairs après les actions sensibles** : confirmation avant retrait d'une candidature, messages de succès/erreur après un envoi.
3. **Annuaire simple à utiliser** : recherche, filtre, remise à zéro et nombre de résultats visibles.

## 3. Axes d'amélioration

1. **Pages hétérogènes** : la page « Établissements » utilise un tableau avec bordure en attribut HTML et des messages simples, alors que « Entreprises » utilise des cartes et des alertes. Uniformiser le style.
2. **Menu replié** : toute la navigation est dans un bloc « Menu » à déplier, y compris sur grand écran, ce qui ajoute un clic.
3. **Lien « Mes offres » invisible** : la route est volontairement désactivée dans `config/routes.php` ; le partenaire doit passer par le profil.
4. **Page Contact réservée aux connectés** : un visiteur ne peut pas contacter l'assistance.

> Avant livraison : confirmer chaque point « À confirmer à l'écran » et ajouter une capture si possible.