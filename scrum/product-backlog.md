
# Product Backlog : Blog des Lauréats

## 1. Règles du Backlog

Le Product Backlog s'appuie sur la Vision Produit et les Personas du projet.

- **Format User Story :** En tant que [Persona], je veux [Action] afin de [Bénéfice].
- **Critères INVEST :** Indépendante, Négociable, Valeur, Estimable, Petite et Testable.
- **Priorisation MoSCoW :** Must Have, Should Have, Could Have et Won't Have.
- **Estimation :** Utilisation de la suite de Fibonacci (1, 2, 3, 5, 8).

## 2. Grands Blocs (Epics)

- **Epic 1 — Lecture & Recherche :** Accueil, lecture des articles, catégories, tags et recherche.
- **Epic 2 — Auteurs & Profils :** Inscription, connexion, profils des lauréats et annuaire.
- **Epic 3 — Rédaction & Modération :** Création, modification, soumission et validation des articles.
- **Epic 4 — Administration & API :** Gestion des catégories, des tags, des rôles, des permissions et API JSON.

## 3. Liste des User Stories

### Must Have (Indispensable)

**US-01 — Lire un article (Epic 1, 2 pts)**

En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d'un lauréat.

**US-02 — Voir les derniers articles (Epic 1, 3 pts)**

En tant que lecteur, je veux voir les derniers articles sur la page d'accueil afin de suivre les nouveautés du blog.

**US-03 — Filtrer les articles par catégorie (Epic 1, 2 pts)**

En tant que lecteur, je veux filtrer les articles par catégorie afin de trouver rapidement les sujets qui m'intéressent.

**US-04 — Gérer les catégories (Epic 4, 3 pts)**

En tant qu'administrateur, je veux créer, modifier et supprimer des catégories afin d'organiser les articles du blog.

**US-05 — Se connecter et modifier son profil (Epic 2, 3 pts)**

En tant que lauréat, je veux me connecter et modifier mon profil afin de présenter mon parcours professionnel.

**US-06 — Créer et modifier un article (Epic 3, 5 pts)**

En tant que lauréat, je veux créer et modifier mes articles avec des tags afin de partager mon expérience professionnelle.

**US-07 — Enregistrer et soumettre un article (Epic 3, 3 pts)**

En tant que lauréat, je veux enregistrer mon article comme brouillon puis le soumettre pour validation afin de le faire examiner avant sa publication.

**US-08 — Valider ou refuser un article (Epic 3, 5 pts)**

En tant que modérateur, je veux valider ou refuser les articles soumis afin de garantir la qualité du contenu publié.

**US-09 — Rechercher des articles sans recharger la page (Epic 1, 5 pts)**

En tant que lecteur, je veux rechercher et filtrer les articles sans recharger la page afin de trouver rapidement le contenu souhaité.

**US-10 — Gérer les rôles et permissions (Epic 4, 5 pts)**

En tant qu'administrateur, je veux attribuer des rôles et des permissions aux utilisateurs afin de contrôler leurs accès au blog.

### Should Have (Utile)

**US-11 — Consulter l'annuaire des lauréats (Epic 2, 3 pts)**

En tant que lecteur, je veux consulter l'annuaire des lauréats et leurs profils afin de découvrir leurs parcours professionnels.

**US-12 — Afficher le temps de lecture (Epic 1, 1 pt)**

En tant que lecteur, je veux voir le temps de lecture estimé d'un article afin de savoir combien de temps est nécessaire pour le lire.

**US-13 — Accéder aux données via une API JSON (Epic 4, 3 pts)**

En tant que développeur, je veux accéder aux données du blog via une API JSON sécurisée avec Laravel Sanctum afin de les utiliser dans d'autres applications.

### Could Have (Confort)

**US-14 — Partager un article (Epic 1, 2 pts)**

En tant que lecteur, je veux partager un article sur les réseaux sociaux afin de faire découvrir son contenu à d'autres personnes.

### Won't Have (Hors périmètre de cette version)

Les fonctionnalités non prévues dans cette première version seront étudiées dans une version future du produit.

## 4. Résumé des priorités

| Priorité | User Stories |
|---|---|
| Must Have | US-01 à US-10 |
| Should Have | US-11 à US-13 |
| Could Have | US-14 |
| Won't Have | Fonctionnalités futures non retenues |

## 5. Estimation des efforts

Les Story Points sont estimés selon la complexité, l'effort et l'incertitude de chaque User Story.

La suite de Fibonacci utilisée est : 1, 2, 3, 5, 8.

Ces estimations restent à valider avec l'équipe et le Product Owner.
