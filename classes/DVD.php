<?php
namespace Classes;

class DVD extends Material implements \Interfaces\Reservable {
    // Propietats específiques del DVD
    private int $duracio;           // Duració en minuts
    private ?string $usuariReserva = null; // Usuari que ha reservat el DVD

    // Constructor amb les propietats del pare + duració
    public function __construct(
        int $id,
        string $titol,
        string $autor,
        int $anyPublicacio,
        int $duracio
    ) {
        // Crida al constructor de la classe pare
        parent::__construct($id, $titol, $autor, $anyPublicacio);

        // Validació de la duració
        if ($duracio <= 0) {
            throw new \InvalidArgumentException("La duració ha de ser més gran que 0 minuts.");
        }

        $this->duracio = $duracio;

        // Registrar acció d'historial amb el trait Auditoria
        $this->registrarAccio("creat", "DVD creat: $titol");
    }

    // Implementació del mètode abstracte calcularMulta
    public function calcularMulta(int $diesRetard): float {
        return $diesRetard * 1.00; // 1€ per dia de retard
    }

    // Implementació del mètode abstracte getTipus
    public function getTipus(): string {
        return "DVD";
    }

    // Getter de la duració
    public function getDuracio(): int {
        return $this->duracio;
    }

    // Setter de la duració amb validació
    public function setDuracio(int $minuts): void {
        if ($minuts <= 0) {
            throw new \InvalidArgumentException("La duració ha de ser més gran que 0 minuts.");
        }
        $this->duracio = $minuts;
        $this->registrarAccio("actualitzat", "Duració canviada a $minuts minuts");
    }

    // Retorna la duració en format "2h 30min"
    public function getDuracioFormatada(): string {
        $hores = intdiv($this->duracio, 60); // hores completes
        $minuts = $this->duracio % 60;       // minuts restants
        return "{$hores}h {$minuts}min";
    }

    // Mètodes de la interfície Reservable
    public function reservar(string $nomUsuari): bool {
        if ($this->estaReservat()) {
            return false; // ja està reservat
        }
        $this->usuariReserva = $nomUsuari;
        $this->registrarAccio("reservat", "Reservat per $nomUsuari");
        return true;
    }

    public function cancelarReserva(): bool {
        if (!$this->estaReservat()) {
            return false; // no hi ha reserva activa
        }
        $this->registrarAccio("reserva_cancel·lada", "Reserva cancel·lada per {$this->usuariReserva}");
        $this->usuariReserva = null;
        return true;
    }

    // Comprova si està reservat
    public function estaReservat(): bool {
        return $this->usuariReserva !== null;
    }

    // Retorna l'usuari que ha reservat, o null si no n'hi ha
    public function getUsuariReserva(): ?string {
        return $this->usuariReserva;
    }
}
