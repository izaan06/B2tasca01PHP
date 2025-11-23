<?php
namespace Classes;

use DateTime;

// Classe Prestec que representa un préstec d'un material a un usuari
class Prestec {
    private Material $material; // Material que es presta
    private Usuari $usuari; // Usuari que rep el préstec
    private DateTime $dataPrestec; // Data en què es fa el préstec
    private ?DateTime $dataRetorn = null; // Data en què es retorna el material (null si encara no s'ha retornat)
    private int $diesLimitPrestec; // Dies màxims del préstec abans que caduqui

    // Constructor que inicialitza el préstec
    public function __construct(Material $material, Usuari $usuari, int $diesLimit = 14) {
        $this->material = $material;
        $this->usuari = $usuari;
        $this->diesLimitPrestec = $diesLimit;
        $this->dataPrestec = new DateTime(); // Assigna la data actual com a data del préstec
    }

    // Mètode per retornar el material
    public function retornar(): void {
        $this->dataRetorn = new DateTime(); // Assigna la data actual com a data de retorn
    }

    // Calcula els dies de retard (0 si no hi ha retard)
    public function calcularDiesRetard(): int {
        if (!$this->dataRetorn) return 0; // Si encara no s'ha retornat, no hi ha retard
        $diff = $this->dataPrestec->diff($this->dataRetorn); // Diferència entre préstec i retorn
        $diesRetard = $diff->days - $this->diesLimitPrestec; // Calcula els dies de retard efectius
        return max(0, $diesRetard); // No pot ser negatiu
    }

    // Calcula la multa segons els dies de retard
    public function calcularMulta(): float {
        $diesRetard = $this->calcularDiesRetard();
        return $this->material->calcularMulta($diesRetard); // Delegar el càlcul a l'objecte Material
    }

    // Comprova si el préstec està vençut (dies pendents < 0)
    public function estaVençut(): bool {
        return $this->getDiesPendents() < 0;
    }
    
    // Calcula els dies que queden abans de l'expiració del préstec
    public function getDiesPendents(): int {
        $ara = new DateTime(); // Data actual
        $diff = $this->dataPrestec->diff($ara); // Diferència amb la data del préstec
        return $this->diesLimitPrestec - $diff->days; // Dies restants
    }

    // ----------------------
    // GETTERS
    // ----------------------

    public function getMaterial(): Material { 
        return $this->material; 
    }

    public function getUsuari(): Usuari { 
        return $this->usuari; 
    }

    public function getDataPrestec(): DateTime { 
        return $this->dataPrestec; 
    }

    public function getDataRetorn(): ?DateTime { 
        return $this->dataRetorn; 
    }

    public function getDiesLimitPrestec(): int { 
        return $this->diesLimitPrestec; 
    }

}
