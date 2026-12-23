# Sprint 1 — Blog des Lauréats

## 1. Niveau d'encadrement

Découvrir (Imiter).

## 2. Sprint Goal

Permettre au lecteur de consulter un article publié
depuis la page d'accueil du Blog des Lauréats, en
utilisant Laravel, MySQL et une architecture MVC
avec une couche Service.

## 3. User Story

### US-01 — Lire un article

En tant que lecteur, je veux lire un article publié
complet afin de découvrir les conseils d'un lauréat.

- Epic : Epic 1 — Lecture & Recherche
- Priorité : Must Have
- Estimation : 2 Story Points

## 4. Critères d'acceptation

- Le lecteur peut accéder à la page d'accueil.
- La page d'accueil affiche les articles publiés.
- Les articles non publiés ne sont pas accessibles.
- Le lecteur peut accéder au détail d'un article.
- La page de détail affiche le titre et le contenu complet.
- Une page 404 est affichée si l'article est introuvable.
- Un message est affiché si aucun article n'est disponible.
- La liste des articles est paginée.
- Les pages sont responsives.

## 5. Découpage en tâches techniques

### 5.1. Architecture et conception

- T01 — Rédiger l'ADR-01 : architecture MVC + Service.
- T02 — Réaliser le diagramme de contexte.
- T03 — Réaliser le diagramme de cas d'utilisation.
- T04 — Réaliser le diagramme de classes statique.

### 5.2. Base de données

- T05 — Configurer MySQL et créer la migration articles.
- T06 — Créer le modèle Eloquent Article.
- T07 — Créer ArticleFactory et ArticleSeeder.

### 5.3. Back-end

- T08 — Créer ArticleService.
- T09 — Créer HomeController, ArticleController et les routes.

### 5.4. Front-end

- T10 — Créer le layout Blade et compiler les assets.
- T11 — Créer la page d'accueil des articles.
- T12 — Créer la page de détail et la page 404.
- T13 — Ajouter la pagination.

### 5.5. Tests

- T14 — Préparer la base de test et RefreshDatabase.
- T15 — Créer le test unitaire ArticleServiceTest.
- T16 — Créer le test Feature ArticleConsultationTest.

### 5.6. Clôture du Sprint

- T17 — Contrôler la qualité et rédiger le rapport DoD.
- T18 — Réaliser la Sprint Review.
- T19 — Affiner le backlog et réaliser la rétrospective.

## 6. Sprint Backlog — Issues et commits

| ID | Issue GitHub | Message de commit | Statut |
|---|---|---|---|
| T01 | US-01 — Rédiger ADR-01 | `docs: document MVC and service architecture. Closes #X` | To Do |
| T02 | US-01 — Diagramme de contexte | `docs: add context diagram. Closes #X` | To Do |
| T03 | US-01 — Diagramme de cas d'utilisation | `docs: add use case diagram. Closes #X` | To Do |
| T04 | US-01 — Diagramme de classes | `docs: add class diagram. Closes #X` | To Do |
| T05 | US-01 — MySQL et migration articles | `feat: configure MySQL and create articles migration. Closes #X` | To Do |
| T06 | US-01 — Modèle Article | `feat: create Article model. Closes #X` | To Do |
| T07 | US-01 — Factory et Seeder | `feat: add article factory and seeder. Closes #X` | To Do |
| T08 | US-01 — ArticleService | `feat: create ArticleService. Closes #X` | To Do |
| T09 | US-01 — Controllers et routes | `feat: add article controllers and routes. Closes #X` | To Do |
| T10 | US-01 — Layout Blade et assets | `feat: create Blade layout and configure assets. Closes #X` | To Do |
| T11 | US-01 — Page d'accueil | `feat: create articles homepage. Closes #X` | To Do |
| T12 | US-01 — Détail article et page 404 | `feat: create article details and 404 page. Closes #X` | To Do |
| T13 | US-01 — Pagination | `feat: add articles pagination. Closes #X` | To Do |
| T14 | US-01 — Environnement de test | `test: configure testing database. Closes #X` | To Do |
| T15 | US-01 — Test unitaire | `test: add ArticleServiceTest. Closes #X` | To Do |
| T16 | US-01 — Test Feature | `test: add ArticleConsultationTest. Closes #X` | To Do |
| T17 | US-01 — Rapport DoD | `docs: add sprint 1 DoD report. Closes #X` | To Do |
| T18 | US-01 — Sprint Review | `docs: add sprint 1 review report. Closes #X` | To Do |
| T19 | US-01 — Rétrospective et backlog | `docs: add retrospective and refine backlog. Closes #X` | To Do |

## 7. Definition of Done (DoD)

- [ ] Les diagrammes UML sont réalisés.
- [ ] L'ADR-01 est rédigé.
- [ ] L'architecture MVC + Service est respectée.
- [ ] La migration articles fonctionne correctement.
- [ ] Le modèle Article est fonctionnel.
- [ ] Les données de test sont générées.
- [ ] Les articles publiés sont accessibles.
- [ ] Les articles non publiés sont inaccessibles.
- [ ] La page d'accueil est fonctionnelle.
- [ ] La page de détail est fonctionnelle.
- [ ] La page 404 est fonctionnelle.
- [ ] La pagination fonctionne correctement.
- [ ] Les pages sont responsives.
- [ ] Les tests Unit et Feature passent.
- [ ] Les critères d'acceptation de US-01 sont validés.
- [ ] Le code est versionné sur GitHub.
- [ ] Les Issues sont fermées par les commits associés.
- [ ] La documentation est à jour.

## 8. Clôture du Sprint

- [ ] Rapport de contrôle de la DoD.
- [ ] Sprint Review et démonstration de l'application.
- [ ] Sprint Retrospective.
- [ ] Affinement du Product Backlog pour le Sprint 2.
