# User Flow — Projet Technique Movie

## 1. Objectif

Définir le parcours suivi par un utilisateur pour accéder à l'application Movie, rechercher un film et consulter ses détails.

## 2. Scénario principal

Un visiteur souhaite rechercher un film et consulter ses informations.

1. Il accède à l'application Movie.
2. Il arrive sur la page d'accueil.
3. Il consulte les films disponibles.
4. Il saisit le nom du film à rechercher.
5. L'application vérifie si le champ de recherche est vide.
6. Si le champ n'est pas vide, l'application lance la recherche.
7. Si le film existe, l'application affiche les résultats.
8. Le visiteur sélectionne le film souhaité.
9. L'application affiche les détails du film.

## 3. Décisions et cas particuliers

### Cas 1 : Recherche vide
Si l'utilisateur lance une recherche sans saisir de nom, l'application affiche un message lui demandant de saisir un nom de film.

### Cas 2 : Film trouvé
L'application affiche les résultats correspondants. L'utilisateur peut sélectionner un film et consulter ses détails.

### Cas 3 : Aucun film trouvé
L'application affiche le message « Aucun film trouvé ». L'utilisateur peut modifier sa recherche et réessayer.

## 4. Diagramme User Flow (Mermaid)

```mermaid
flowchart TD
    A([Début]) --> B[Accéder à l'application Movie]
    B --> C[Afficher la page d'accueil]
    C --> D[Consulter les films disponibles]
    D --> E[Saisir le nom du film]
    E --> F{Recherche vide ?}

    F -->|Oui| G[Afficher un message demandant un nom]
    G --> E

    F -->|Non| H[Lancer la recherche]
    H --> I{Film trouvé ?}

    I -->|Oui| J[Afficher les résultats]
    J --> K[Sélectionner un film]
    K --> L[Afficher les détails du film]
    L --> M([Fin])

    I -->|Non| N[Afficher Aucun film trouvé]
    N --> O[Modifier la recherche]
    O --> E
```

## 5. Résultat attendu

L'utilisateur peut :
- Accéder à l'application.
- Consulter les films disponibles.
- Rechercher un film par son nom.
- Consulter les résultats.
- Accéder aux détails d'un film.
- Modifier sa recherche si aucun résultat n'est trouvé.

## 6. Livrable

- **Nom du fichier :** `decouvrir-user-flow.md`
- **Emplacement :** `tutoriels/design/parcours-utilisateur-prototypage/user-flow/`
- **Branche Git :** `sprint0`

## 7. Définitions

- **User Flow :** Schéma qui représente le parcours suivi par un utilisateur dans une application.
- **Scénario principal :** Suite d'étapes permettant à l'utilisateur d'atteindre son objectif.
- **Action :** Opération effectuée par l'utilisateur ou par le système.
- **Décision :** Question qui oriente le parcours vers plusieurs possibilités.
- **Cas vide (Empty State) :** Situation dans laquelle aucun résultat n'est disponible.
- **Mermaid :** Langage permettant de créer des diagrammes à partir du texte.