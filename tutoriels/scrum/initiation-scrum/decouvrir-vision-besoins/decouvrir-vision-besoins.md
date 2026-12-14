# Découvrir la Vision Produit et les User Stories

## 1. Introduction

Avant de commencer le développement d'un projet, il faut comprendre son objectif, identifier les besoins des utilisateurs et définir les fonctionnalités principales.

Cette étape permet de savoir :
- Pour qui nous développons le produit.
- Quel problème nous voulons résoudre.
- Quel objectif nous voulons atteindre.
- Ce que l'utilisateur souhaite faire avec le produit.

---

## 2. Le Point de Vue (POV)

### Définition

Le POV (Point of View) est une phrase qui explique trois éléments :

- **L'utilisateur :** qui va utiliser notre produit ?
- **Le besoin :** qu'est-ce que cet utilisateur veut faire ?
- **Le problème :** pourquoi a-t-il besoin de cette solution ?

En résumé, le POV permet de comprendre le besoin de l'utilisateur et le problème que notre produit doit résoudre.

### Exemple

Un étudiant a besoin d'organiser ses tâches et de suivre son travail, car il peut oublier certaines tâches et avoir des difficultés à gérer son temps.

Dans cet exemple :
- Utilisateur : étudiant.
- Besoin : organiser ses tâches.
- Problème : oublier les tâches et mal gérer son temps.

---

## 3. Le Product Goal (Objectif du produit)

### Définition

Le Product Goal est l'objectif principal que le produit cherche à atteindre.

Il explique ce que nous voulons réaliser avec notre application et quelle valeur elle doit apporter aux utilisateurs.

En résumé, il répond à la question :

**Pourquoi développons-nous ce produit ?**

### Exemple

Créer une application simple qui permet aux étudiants d'organiser leurs tâches, de suivre leur progression et de mieux gérer leur travail.

---

## 4. La User Story (Histoire utilisateur)

### Définition

Une User Story est une phrase courte qui décrit une fonctionnalité du point de vue de l'utilisateur.

Elle explique ce que l'utilisateur veut faire et pourquoi il veut le faire.

### Format standard

**En tant que** [type d'utilisateur],  
**je veux** [action ou besoin],  
**afin de** [objectif ou avantage].

### Exemple

En tant qu'étudiant, je veux ajouter une tâche afin de ne pas oublier le travail que je dois réaliser.

Dans cet exemple :
- En tant que : étudiant (l'utilisateur).
- Je veux : ajouter une tâche (le besoin).
- Afin de : ne pas oublier mon travail (la valeur).

---

## 5. Les critères INVEST

### Définition

INVEST est un ensemble de six critères qui permettent de vérifier si une User Story est bien rédigée.

Chaque lettre représente un critère :

| Lettre | Terme | Définition simple |
|---|---|---|
| I | Independent | La User Story doit être indépendante des autres histoires autant que possible. |
| N | Negotiable | Les détails de la User Story peuvent être discutés et modifiés avec l'équipe. |
| V | Valuable | La User Story doit apporter une vraie valeur à l'utilisateur. |
| E | Estimable | L'équipe doit pouvoir comprendre le travail et estimer son effort. |
| S | Small | La User Story doit être suffisamment petite pour être réalisée dans un délai court. |
| T | Testable | Il doit être possible de vérifier si la User Story fonctionne correctement. |

---

## 6. Les critères d'acceptation (Acceptance Criteria)

### Définition

Les critères d'acceptation sont des conditions précises qui permettent de vérifier si une fonctionnalité fonctionne comme prévu.

Ils indiquent ce que l'application doit faire pour que la User Story soit considérée comme terminée.

### Exemple

Pour la fonctionnalité « Ajouter une tâche » :

- Le titre de la tâche est obligatoire.
- L'utilisateur peut saisir le titre de la tâche.
- La tâche doit être enregistrée après validation.
- La tâche enregistrée doit apparaître dans la liste des tâches.

---

# 7. Application sur le projet technique

## 7.1. POV du projet

Un étudiant a besoin d'organiser ses tâches et de suivre son travail, car il peut oublier certaines tâches et avoir des difficultés à gérer son temps.

## 7.2. Product Goal du projet

Créer une application TodoList qui permet aux étudiants d'ajouter, de consulter et de gérer leurs tâches facilement afin de mieux organiser leur travail.

## 7.3. User Story 1 : Ajouter une tâche

**User Story :**

En tant qu'étudiant, je veux ajouter une tâche afin de ne pas oublier le travail que je dois réaliser.

**Critères d'acceptation :**

- Le titre de la tâche est obligatoire.
- L'utilisateur peut saisir un titre et une description.
- L'utilisateur peut valider l'ajout de la tâche.
- La tâche ajoutée apparaît dans la liste des tâches.
- Si le titre est vide, l'application affiche un message d'erreur.

## 7.4. User Story 2 : Consulter les tâches

**User Story :**

En tant qu'étudiant, je veux consulter la liste de mes tâches afin de connaître le travail que je dois réaliser.

**Critères d'acceptation :**

- L'application affiche la liste des tâches enregistrées.
- Chaque tâche affiche son titre et sa description.
- Si aucune tâche n'existe, l'application affiche un message indiquant que la liste est vide.
- La liste se met à jour après l'ajout d'une nouvelle tâche.

---

## 8. Conclusion

La Vision Produit permet de comprendre le problème à résoudre et l'objectif du produit.

Le POV identifie l'utilisateur, son besoin et son problème.

Le Product Goal définit l'objectif principal du produit.

Les User Stories décrivent les besoins des utilisateurs, tandis que les critères d'acceptation permettent de vérifier que les fonctionnalités répondent correctement à ces besoins.