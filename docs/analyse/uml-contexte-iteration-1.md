# Diagramme de contexte — Itération 1

## Objectif

Identifier les acteurs externes et les limites du Blog des Lauréats.

```mermaid
flowchart LR
    V[Visiteur] -->|Consulter les articles| B[Blog des Lauréats]
    A[Lauréat Auteur] -->|Rédiger et soumettre des articles| B
    M[Modérateur / Admin] -->|Modérer et administrer| B
```

Le système comprend les fonctionnalités du blog. Les acteurs restent externes au système. Le Sprint 1 concerne uniquement la consultation par le visiteur (US-01). Les autres interactions relèvent des futurs sprints.
