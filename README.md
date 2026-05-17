# Bibliothèque PHP — Exercice POO

Exercice BTS SIO SLAM — Modélisation d'une bibliothèque en PHP orienté objet.

## Contexte

Implémentation des classes `Livre` et `Adherent` pour gérer les emprunts
d'une bibliothèque municipale.

## Structure

```
src/
  Livre.php      — Représente un livre (titre, isbn, genre, disponibilité)
  Adherent.php   — Représente un adhérent (nom, prénom, emprunts en cours)
```

## Classes implémentées

### Livre

| Méthode | Description |
|---|---|
| `getTitre()` | Retourne le titre |
| `getIsbn()` | Retourne l'ISBN |
| `isDisponible()` | Retourne true si le livre est disponible |
| `emprunter()` | Marque le livre comme emprunté |
| `retourner()` | Marque le livre comme disponible |

### Adherent

| Méthode | Description |
|---|---|
| `getNom()` | Retourne le nom |
| `getPrenom()` | Retourne le prénom |
| `getNombreEmprunts()` | Retourne le nombre d'emprunts en cours |
| `emprunter(Livre)` | Emprunte un livre — max 3 simultanés |
| `retourner(Livre)` | Rend un livre emprunté |

## Installation

```bash
composer install
```
