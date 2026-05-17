<?php

/**
 * Représente un livre dans la bibliothèque.
 */
class Livre
{
    private string $titre;
    private string $isbn;
    public string $genre;        // ← propriété publique : fail encapsulation
    private bool $disponible = true;

    public function __construct(string $titre, string $isbn, string $genre)
    {
        $this->titre  = $titre;
        $this->isbn   = $isbn;
        $this->genre  = $genre;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    public function isDisponible(): bool
    {
        return $this->disponible;
    }

    public function emprunter(): void
    {
        $this->disponible = false;
    }

    public function retourner(): void
    {
        $this->disponible = true;
    }
}
