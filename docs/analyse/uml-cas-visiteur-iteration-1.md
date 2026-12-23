# Cas d'utilisation du visiteur — Itération 1

```mermaid
flowchart LR
    V[Visiteur]
    subgraph B[Blog des Lauréats]
        L([Consulter la liste des articles publiés])
        D([Lire un article publié complet])
    end
    V --- L
    V --- D
```

Le visiteur peut parcourir les articles publiés et accéder à leur contenu complet. Les autres fonctionnalités du backlog seront intégrées progressivement.
