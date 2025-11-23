<?php

namespace Classes;

use Traits\Auditoria;

// Classe abstracta Material que representa qualsevol tipus de material (llibre, revista, etc.)
abstract class Material {
    use Auditoria; // Trait per registrar accions (crear, prestar, retornar, etc.)

    // Propietats protegides de la classe
    protected int $id;                 // Identificador únic del material
    protected string $titol;           // Títol del material
    protected string $autor;           // Autor del material
    protected int $anyPublicacio;      // Any de publicació
    protected ?string $usuariPrestat = null; // Usuari que ha prestat el material (null si no està prestat)

    // Constructor per inicialitzar les propietats del material
    public function __construct(
        int $id,
        string $titol,
        string $autor,
        int $anyPublicacio
    ) {
        $this->id = $id;
        $this->titol = $titol;
        $this->autor = $autor;
        $this->anyPublicacio = $anyPublicacio;

        // Registrar l'acció de crear el material
        $this->registrarAccio("creat", "Material creat: $titol");
    }

    // Mètodes abstractes que han d'implementar les classes filles
    abstract public function calcularMulta(int $diesRetard): float; // Calcula la multa segons dies de retard
    abstract public function getTipus(): string; // Retorna el tipus de material (Llibre, Revista, etc.)

    // Mètode per prestar el material
    public function prestar(string $nomUsuari): bool {
        if ($this->usuariPrestat !== null) {
            return false; // Ja està prestat
        }
        $this->usuariPrestat = $nomUsuari; // Assignem l'usuari que pren el material
        $this->registrarAccio("prestat", "Prestado a $nomUsuari");
        return true;
    }

    // Mètode per retornar el material
    public function retornar(): void {
        $this->usuariPrestat = null;
        $this->registrarAccio("retornat");
    }

    // Comprovar si el material està disponible
    public function isDisponible(): bool {
        return $this->usuariPrestat === null;
    }

    // Representació en format string del material
    public function __toString(): string {
        $disponibilitat = $this->isDisponible() ? "Sí" : "No";
        return "{$this->getTipus()} - ID: {$this->id}, Títol: {$this->titol}, Autor: {$this->autor}, Any: {$this->anyPublicacio}, Disponible: $disponibilitat";
    }

    // ----------------------
    // GETTERS I SETTERS
    // ----------------------

    public function getId(): int {
        return $this->id;
    }

    public function getTitol(): string {
        return $this->titol;
    }

    public function getAutor(): string {
        return $this->autor;
    }

    public function getAnyPublicacio(): int {
        return $this->anyPublicacio;
    }

    public function getUsuariPrestat(): ?string {
        return $this->usuariPrestat;
    }

    public function setUsuariPrestat(?string $usuari): void {
        $this->usuariPrestat = $usuari;
    }

}
