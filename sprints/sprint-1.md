
# Sprint 1 — Consultation d'un article

## 1. Niveau d'encadrement

Découvrir (Imiter).

## 2. Sprint Goal

Permettre à un lecteur de consulter le contenu complet
d'un article publié sur le Blog des Lauréats, en respectant
l'architecture MVC + Service et en validant le fonctionnement
par des tests automatisés.

## 3. User Story sélectionnée

- **Identifiant :** US-01
- **Epic :** Epic 1
- **Estimation :** 2 Story Points
- **Priorité :** Must Have

> En tant que lecteur, je veux lire un article publié complet
> afin de découvrir les conseils d'un lauréat.

## 4. Critères d'acceptation

- La page d'accueil affiche une liste paginée des articles publiés.
- Un message est affiché si aucun article publié n'est disponible.
- Le lecteur peut accéder à un article publié depuis la page d'accueil.
- Le titre, l'auteur, la date de publication et le contenu
  complet de l'article sont affichés.
- Un article non publié ne peut pas être consulté.
- Un article inexistant retourne une erreur HTTP 404.
- L'interface est responsive et lisible.
- Les tests automatisés valident le fonctionnement.

## 5. Découpage technique

### T01 — Architecture MVC + Service

**Issue :** [#1](https://github.com/ibrahim-Medkour/blog-des-laureats/issues/1)

- [ ] Rédiger ADR-01.
- [ ] Présenter le contexte architectural.
- [ ] Justifier le choix MVC + Service.
- [ ] Expliquer les responsabilités de chaque couche.
- [ ] Présenter les avantages et les conséquences.

**Commit :**

`docs: document MVC and service architecture. Closes #1`

### T02 — Diagramme de contexte

**Issue :** [#2](https://github.com/ibrahim-Medkour/blog-des-laureats/issues/2)

- [ ] Identifier les acteurs externes.
- [ ] Définir les limites du système.
- [ ] Identifier les interactions avec le système.
- [ ] Réaliser et documenter le diagramme de contexte.

**Commit :**

`docs: add context diagram. Closes #2`

### T03 — Diagramme de cas d'utilisation

**Issue :** [#3](https://github.com/ibrahim-Medkour/blog-des-laureats/issues/3)

- [ ] Identifier les acteurs concernés.
- [ ] Identifier les cas d'utilisation de US-01.
- [ ] Définir les relations UML.
- [ ] Réaliser et documenter le diagramme.

**Commit :**

`docs: add use case diagram. Closes #3`

### T04 — Diagramme de classes statique

**Issue :** [#4](https://github.com/ibrahim-Medkour/blog-des-laureats/issues/4)

- [ ] Identifier les classes nécessaires.
- [ ] Définir les attributs et les méthodes.
- [ ] Identifier les relations entre les classes.
- [ ] Respecter l'architecture MVC + Service.
- [ ] Réaliser et documenter le diagramme de classes.

**Commit :**

`docs: add class diagram. Closes #4`

### T05 — Base de données

**Issue :** [#5](https://github.com/ibrahim-Medkour/blog-des-laureats/issues/5)

- [ ] Configurer MySQL et vérifier la connexion.
- [ ] Définir la structure de la table articles.
- [ ] Créer et exécuter la migration.
- [ ] Créer le modèle Eloquent Article avec `fillable`, `casts` et un scope de publication.
- [ ] Définir les relations nécessaires.
- [ ] Créer ArticleFactory.
- [ ] Créer ArticleSeeder.
- [ ] Générer des articles publiés et non publiés.
- [ ] Vérifier les migrations et les données MySQL.

**Commit :**

`feat: create article model, migration and seed data. Closes #5`

### T06 — Back-end

**Issue :** [#6](https://github.com/ibrahim-Medkour/blog-des-laureats/issues/6)

- [ ] Créer ArticleService en utilisant `Article::query()`.
- [ ] Implémenter la récupération des articles publiés.
- [ ] Implémenter la récupération d'un article publié.
- [ ] Créer `HomeController` et `ArticleController`.
- [ ] Utiliser l'injection de dépendances.
- [ ] Définir les routes nommées.
- [ ] Gérer les articles inexistants ou non publiés (404).
- [ ] Implémenter la pagination des articles publiés.

**Commit :**

`feat: implement article consultation backend. Closes #6`

### T07 — Front-end

**Issue :** [#7](https://github.com/ibrahim-Medkour/blog-des-laureats/issues/7)

- [ ] Créer ou réutiliser un layout Blade.
- [ ] Utiliser Tailwind CSS et Vite.
- [ ] Créer la page d'accueil des articles publiés avec `@forelse` et `route()`, sans réaliser entièrement US-02.
- [ ] Créer la vue de détail d'un article.
- [ ] Afficher le contenu complet de l'article.
- [ ] Gérer les états vides.
- [ ] Prévoir une page d'erreur 404.
- [ ] Afficher les liens de pagination sur la page d'accueil.
- [ ] Vérifier le responsive design.

**Commit :**

`feat: create article consultation views. Closes #7`

### T08 — Tests automatisés

**Issue :** [#8](https://github.com/ibrahim-Medkour/blog-des-laureats/issues/8)

- [ ] Vérifier la configuration de `.env.testing`.
- [ ] Vérifier l'isolation de la base de données de test.
- [ ] Utiliser RefreshDatabase pour les tests avec MySQL.
- [ ] Créer `ArticleServiceTest` avec PHPUnit.
- [ ] Créer `ArticleConsultationTest` avec PHPUnit.
- [ ] Tester la consultation d'un article publié (200).
- [ ] Tester un article inexistant (404).
- [ ] Tester un article non publié (404).
- [ ] Tester la pagination et l'état vide de la page d'accueil.
- [ ] Exécuter `php artisan test`.
- [ ] Corriger les éventuelles erreurs.

**Commit :**

`test: cover article consultation with unit and feature tests. Closes #8`

### T09 — Clôture du Sprint

**Issue :** [#9](https://github.com/ibrahim-Medkour/blog-des-laureats/issues/9)

- [ ] Vérifier les critères d'acceptation de US-01.
- [ ] Vérifier la Definition of Done.
- [ ] Rédiger le rapport de contrôle DoD.
- [ ] Préparer la démonstration de l'incrément.
- [ ] Réaliser la Sprint Review.
- [ ] Rédiger le procès-verbal de la Sprint Review.
- [ ] Recueillir les retours.
- [ ] Affiner le Product Backlog.
- [ ] Réaliser la Sprint Retrospective.
- [ ] Identifier les actions d'amélioration.
- [ ] Vérifier la fermeture des Issues après intégration
      des commits de réalisation.

**Commit :**

`docs: complete sprint 1 review, DoD and retrospective. Closes #9`

## 6. Sprint Backlog

| ID | Tâche | Issue | Statut |
|---|---|---|---|
| T01 | ADR-01 | #1 | Todo |
| T02 | Diagramme de contexte | #2 | Todo |
| T03 | Diagramme de cas d'utilisation | #3 | Todo |
| T04 | Diagramme de classes statique | #4 | Todo |
| T05 | Base de données | #5 | Todo |
| T06 | Back-end | #6 | Todo |
| T07 | Front-end | #7 | Todo |
| T08 | Tests automatisés | #8 | Todo |
| T09 | Clôture du Sprint | #9 | Todo |

## 7. Definition of Done (DoD)

Une User Story est considérée comme terminée lorsque :

- [ ] Tous les critères d'acceptation sont respectés.
- [ ] L'ADR-01 est rédigé et documenté.
- [ ] Les diagrammes UML sont réalisés.
- [ ] Les migrations MySQL fonctionnent.
- [ ] L'architecture MVC + Service est respectée.
- [ ] Le code est propre, lisible et organisé.
- [ ] Les articles publiés sont consultables.
- [ ] Les articles non publiés sont protégés.
- [ ] La page d'accueil, la pagination et l'état vide fonctionnent.
- [ ] L'interface est responsive.
- [ ] Les tests Unit et Feature passent avec succès.
- [ ] La documentation est à jour.
- [ ] Le code est versionné et intégré à la branche principale.
- [ ] Les Issues de réalisation sont fermées par leurs commits.

## 8. Suivi du Sprint

Le suivi des tâches est réalisé sur GitHub Issues
avec le milestone Sprint 1.

Chaque tâche est associée à US-01 et à un message
de commit contenant `Closes #numéro`.

La fermeture automatique intervient lorsque le commit
correspondant est intégré à la branche par défaut.

Pour cette session, le suivi repose sur les Issues GitHub ; le tableau Kanban sera utilisé dans les sessions suivantes. Les statuts prévus sont :

- Todo
- In Progress
- Blocked
- Done

## 9. Incrément attendu

À la fin du Sprint 1, le Blog des Lauréats doit permettre
à un lecteur de consulter intégralement un article publié.

L'incrément doit être fonctionnel, testé, documenté
et prêt à être présenté lors de la Sprint Review.
