<?php
namespace Classes;

class Revista extends Material {
    private int $numeroEdicio;

    public function __construct(
        int $id,
        string $titol,
        string $autor,
        int $anyPublicacio,
        int $numeroEdicio
    ) {
        parent::__construct($id, $titol, $autor, $anyPublicacio);

        if ($numeroEdicio <= 0) {
            throw new \InvalidArgumentException("El número d'edició ha de ser més gran que 0.");
        }

        $this->numeroEdicio = $numeroEdicio;
        $this->registrarAccio("creat", "Revista creada: $titol");
    }

    public function calcularMulta(int $diesRetard): float {
        return 0.25 * $diesRetard;
    }

    public function getTipus(): string {
        return "Revista";
    }

    // Getters i Setters
    public function getNumeroEdicio(): int {
        return $this->numeroEdicio;
    }

    public function setNumeroEdicio(int $numero): void {
        if ($numero <= 0) {
            throw new \InvalidArgumentException("El número d'edició ha de ser més gran que 0.");
        }
        $this->numeroEdicio = $numero;
        $this->registrarAccio("actualitzat", "Número d'edició canviat a $numero");
    }
}