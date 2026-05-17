<?php

/**
 * Représente un adhérent de la bibliothèque.
 */
class Adherent
{
    private string $nom;
    private string $prenom;
    private array $empruntsEnCours = [];

    public function __construct(string $nom, string $prenom)
    {
        $this->nom    = $nom;
        $this->prenom = $prenom;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getNombreEmprunts(): int
    {
        return count($this->empruntsEnCours);
    }

    public function emprunter(Livre $livre): bool
    {
        if (count($this->empruntsEnCours) >= 3) {
            throw new \RuntimeException("Nombre maximum d'emprunts atteint (3).");
        }

        if (!$livre->isDisponible()) {
            return false;
        }

        $livre->emprunter();
        $this->empruntsEnCours[] = $livre;

        return true;
    }

    public function retourner(Livre $livre): void
    {
        // ← pas de vérification que CE adhérent a bien emprunté ce livre
        // → edge case "retourner un livre non emprunté" ne lève pas d'exception
        $livre->retourner();

        $this->empruntsEnCours = array_values(
            array_filter(
                $this->empruntsEnCours,
                fn(Livre $l) => $l->getIsbn() !== $livre->getIsbn()
            )
        );
    }
}
