# UI Kit — Projet Technique Movie

## 1. Palette de couleurs et textes

### A. Couleurs

| Élément | Classe Tailwind CSS | Utilisation |
|---|---|---|
| Couleur principale | `bg-blue-600` | Boutons et éléments principaux |
| Couleur secondaire | `bg-gray-800` | Sections secondaires |
| Fond principal | `bg-gray-950` | Arrière-plan de l'application |
| Fond des cartes | `bg-gray-900` | Cartes des films |
| Texte principal | `text-white` | Titres et textes importants |
| Texte secondaire | `text-gray-400` | Descriptions et informations |

### B. Tailles des textes

| Élément | Classe Tailwind CSS |
|---|---|
| Grand titre | `text-3xl` |
| Titre de carte | `text-xl` |
| Texte normal | `text-base` |
| Petit texte | `text-sm` |

### C. Bordures et ombres

- `rounded-lg` : coins arrondis.
- `shadow-sm` : ombre légère.
- `p-4` : espace intérieur.
- `gap-4` : espace entre les éléments.

---

## 2. Les quatre composants principaux

### A. Header / Navbar

**Rôle :** Permettre à l'utilisateur de naviguer dans l'application.

**Contenu :**
- Logo Movie.
- Menu de navigation.
- Barre de recherche.
- Bouton de connexion.

**Classes Tailwind :**
- `flex` : organiser les éléments horizontalement.
- `justify-between` : séparer les éléments.
- `items-center` : aligner les éléments.
- `bg-gray-900` : arrière-plan.

**Responsive :**
- Desktop : afficher le logo, le menu et la recherche horizontalement.
- Mobile : afficher un menu adapté aux petits écrans.

### B. Hero Section

**Rôle :** Présenter l'application ou mettre en avant un film.

**Contenu :**
- Grand titre.
- Description.
- Image ou affiche d'un film.
- Bouton pour découvrir les films.

**Classes Tailwind :**
- `bg-gray-950` : arrière-plan.
- `text-3xl` : grand titre.
- `text-white` : texte blanc.
- `p-8` : espacement intérieur.
- `rounded-lg` : coins arrondis.

**Responsive :**
- Desktop : afficher le texte et l'image côte à côte.
- Mobile : afficher le contenu verticalement.

### C. Card (Carte de film)

**Rôle :** Présenter les informations d'un film.

**Contenu :**
- Affiche du film.
- Nom du film.
- Genre.
- Description.
- Bouton pour consulter les détails.

**Classes Tailwind :**
- `bg-gray-900` : arrière-plan de la carte.
- `rounded-lg` : coins arrondis.
- `shadow-sm` : ombre légère.
- `p-4` : espacement intérieur.
- `text-white` : texte blanc.

**Responsive :**
- Desktop : afficher plusieurs cartes sur une ligne.
- Mobile : afficher les cartes sur une seule colonne.

### D. Footer

**Rôle :** Afficher les informations complémentaires de l'application.

**Contenu :**
- Nom de l'application Movie.
- Liens utiles.
- Informations de contact.
- Copyright.

**Classes Tailwind :**
- `bg-gray-900` : arrière-plan.
- `text-gray-400` : couleur du texte.
- `p-6` : espacement intérieur.
- `text-center` : alignement du texte.

**Responsive :**
- Desktop : organiser les informations en plusieurs colonnes.
- Mobile : afficher les informations verticalement.

---

## 3. Conclusion

L'UI Kit du projet Movie permet de définir une identité visuelle cohérente pour l'application.

L'utilisation de Tailwind CSS facilite la personnalisation des styles et Preline UI permet de réutiliser des composants prêts à l'emploi.

Le design sera responsive afin de s'adapter aux mobiles et aux ordinateurs.