# UI Kit — Blog des Lauréats

## 1. Identité visuelle

**Nom du projet :** Blog des Lauréats

**Description :** Plateforme permettant aux lauréats de partager des articles, des tutoriels et des conseils professionnels.

**Style :** Moderne, professionnel, simple et accessible.

## 2. Palette de couleurs

| Élément | Couleur Tailwind | Utilisation |
|---|---|---|
| Primaire | `indigo-600` | Boutons principaux, liens |
| Primaire Hover | `indigo-700` | Survol des boutons |
| Fond | `slate-50` | Arrière-plan |
| Surface | `white` | Cartes et sections |
| Texte principal | `slate-900` | Titres |
| Texte secondaire | `slate-500` | Descriptions |
| Bordure | `slate-200` | Séparateurs |

### Couleurs des catégories

| Catégorie | Couleur |
|---|---|
| Conseils Carrière | `blue-100` / `blue-700` |
| Tutoriels Laravel | `red-100` / `red-700` |
| Insertion Professionnelle | `green-100` / `green-700` |
| Architecture & Bonnes Pratiques | `purple-100` / `purple-700` |

## 3. Typographie

Police : `Inter` ou `sans-serif`.

| Élément | Classes Tailwind |
|---|---|
| Titre principal | `text-4xl font-bold` |
| Titre de section | `text-2xl font-bold` |
| Titre d'article | `text-lg font-semibold` |
| Texte normal | `text-base` |
| Description | `text-sm text-slate-500` |
| Petit texte | `text-xs` |

## 4. Boutons

### Bouton principal
`bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700 transition`

### Bouton secondaire
`border border-slate-200 text-slate-700 px-5 py-3 rounded-lg hover:bg-slate-50`

## 5. Badges

Classes communes :

`inline-flex items-center rounded-full px-3 py-1 text-xs font-medium`

Les couleurs changent selon la catégorie.

## 6. Champ de recherche

Classes :

`w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500`

Placeholder : Rechercher un article...

## 7. Cartes d'articles

Classes principales :

`bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition`

Chaque carte contient :

- Une catégorie.
- Un titre.
- Une description.
- Un auteur.
- Une date de publication.
- Un bouton ou une action de lecture.

## 8. Navigation

Classes :

`flex items-center justify-between bg-white border-b border-slate-200`

Éléments :

- Logo Blog des Lauréats.
- Accueil.
- Articles.
- À propos.
- Recherche.
- Bouton Espace Lauréat.

## 9. Footer

Classes :

`bg-slate-900 text-slate-300 py-10`

Contenu :

- Nom du projet.
- Description.
- Liens utiles.
- Informations de copyright.

## 10. Responsive Design

- Mobile : une seule colonne.
- Tablette : deux colonnes.
- Desktop : trois colonnes.
- Menu mobile avec ouverture et fermeture.
- Recherche adaptée à la largeur de l'écran.