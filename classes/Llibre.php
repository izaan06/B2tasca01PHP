<?php
namespace Classes;

class Llibre extends Material implements \Interfaces\Reservable {

    // Propietats específiques del llibre
    private int $numeroPagines;          // Número de pàgines del llibre
    private ?string $usuariReserva = null; // Usuari que ha reservat el llibre

    // Constructor amb les propietats del pare + número de pàgines
    public function __construct(
        int $id,
        string $titol,
        string $autor,
        int $anyPublicacio,
        int $numeroPagines 
    ) { 
        // Crida al constructor de la classe pare
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        
        // Validació del número de pàgines
        if ($numeroPagines <= 0) {
            throw new \InvalidArgumentException("El número de pàgines ha de ser més gran que 0.");
        }

        // Assignació de les pàgines
        $this->numeroPagines = $numeroPagines;

        // Registrar la creació del llibre
        $this->registrarAccio("creat", "Llibre creat: $titol");
    }

    // Implementació del mètode abstracte calcularMulta
    public function calcularMulta(int $diesRetard): float {
        return $diesRetard * 0.50; // 0.50€ per dia de retard
    }

    // Implementació del mètode abstracte getTipus
    public function getTipus(): string {
        return "Llibre";
    }

    // Getter del número de pàgines
    public function getNumeroPagines(): int {
        return $this->numeroPagines;
    }

    // Setter del número de pàgines amb validació
    public function setNumeroPagines(int $pagines): void {
        if ($pagines <= 0) {
            throw new \InvalidArgumentException("El número de pàgines ha de ser més gran que 0.");
        }
        $this->numeroPagines = $pagines;
        $this->registrarAccio("actualitzat", "Número de pàgines canviat a $pagines");
    }

    // -----------------------------------
    // Mètodes de la interfície Reservable
    // -----------------------------------

    // Reserva el llibre per un usuari
    public function reservar(string $nomUsuari): bool {
        if ($this->estaReservat()) {
            return false; // ja està reservat
        }
        $this->usuariReserva = $nomUsuari;
        $this->registrarAccio("reservat", "Reservat per $nomUsuari");
        return true;
    }

    // Cancel·la la reserva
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
