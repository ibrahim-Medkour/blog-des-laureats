# Cas d'utilisation du Sprint 1 — Itération 1

## US-01 — Lire un article

```mermaid
flowchart LR
    V[Visiteur]
    subgraph B[Blog des Lauréats]
        L([Consulter la liste paginée des articles publiés])
        D([Lire un article publié complet])
    end
    V --- L
    V --- D
```

## Scénario nominal

1. Le visiteur accède à la page d'accueil.
2. Le système affiche les articles publiés avec pagination.
3. Le visiteur sélectionne un article.
4. Le système affiche son titre, son auteur, sa date de publication et son contenu.

## Scénarios alternatifs

- Aucun article publié : afficher un message adapté.
- Article inexistant ou non publié : retourner une erreur HTTP 404.

Le périmètre est limité à US-01 ; la réalisation complète de US-02 est hors sprint.
