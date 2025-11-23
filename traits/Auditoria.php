<?php 
namespace Traits;

trait Auditoria {
    // Array on guardarem totes les accions realitzades sobre l'objecte
    private array $historial = [];

    // Afegeix una acció nova a l'historial amb data i hora
    public function registrarAccio(string $accio, string $detalls = ''): void {
        $this->historial[] = [
            'accio' => $accio,               // Nom de l'acció realitzada
            'detalls' => $detalls,           // Informació addicional sobre l'acció
            'timestamp' => date('Y-m-d H:i:s') // Marca temporal de quan s'ha registrat l'acció
        ];
    }

    // Retorna tot l'historial d'accions
    public function obtenirHistorial(): array {
        return $this->historial;
    }

    // Retorna l'última acció realitzada o null si no n'hi ha cap
    public function obtenirUltimaAccio(): ?array {
        if (empty($this->historial)) {
            return null; // No hi ha cap acció registrada
        }
        return end($this->historial); // Torna l'últim element de l'array
    }

    // Buida tot l'historial d'accions
    public function netejarHistorial(): void {
        $this->historial = [];
    }
}
