# Diagramme de classes statique — Itération 1

## Entité métier

```mermaid
classDiagram
    class Article {
        +int id
        +string title
        +text content
        +string author
        +datetime published_at
        +datetime created_at
        +datetime updated_at
    }
```

Un article est consultable lorsque sa date de publication est renseignée et atteinte. Le nom de l'auteur est représenté ici par un attribut simple ; la structure définitive sera validée lors de la conception de la base de données.

## Architecture prévue

Le modèle Eloquent Article représente les données. ArticleService porte les règles de consultation et HomeController / ArticleController traitent les requêtes et transmettent les données aux vues Blade. Ces composants techniques ne figurent pas dans le diagramme métier statique.

Cette conception pourra évoluer lors des prochains sprints.
