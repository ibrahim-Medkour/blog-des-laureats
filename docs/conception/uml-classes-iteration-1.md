# Diagramme de classes statique — Itération 1

**Phase : Conception | Sprint : 1**

```mermaid
classDiagram
    class Article {
        +int id
        +string title
        +string slug
        +text excerpt
        +longText content
        +string author_name
        +int reading_time
        +boolean is_published
        +datetime published_at
    }
```

La classe Article représente les données métier nécessaires à la consultation. Le slug identifie l'article dans l'URL, excerpt contient son résumé et reading_time indique le temps de lecture en minutes. is_published indique son état de publication et published_at sa date de publication.

Le diagramme reste limité à l'entité métier, sans contrôleurs ni services.
