<?php
namespace Classes;

use DateTime;
use Exceptions\EmailInvalidException;

class Usuari {
    private string $nom;
    private string $email;
    private array $materialsPrestat = [];
    private DateTime $dataRegistre;

    public function __construct(string $nom, string $email) {
        $this->nom = $nom;
        $this->setEmail($email);
        $this->dataRegistre = new \Datetime();
    }

    // Permet llegir propietats privades
    public function __get(string $propietat): mixed {
        return $this->$propietat ?? null;
    }

    // Permet escriure propietats, només email amb validació
    public function __set(string $propietat, mixed $valor):void {
        if ($propietat === 'email') {
            $this->validarEmail($valor);
            $this->$propietat = $valor;
        } else {
            throw new \Exception("No es pot modificar {$propietat}");
        }
    }

    // Quan es serialitza
    public function __sleep(): array {
        return ['nom', 'email', 'materialsPrestat', 'dataRegistre'];
    }

    public function __wakeup(): void {
        // Assegura que materialsPrestat sigui sempre un array
        $this->materialsPrestat = $this->materialsPrestat ?? [];

        // Validar email després de serielitzar
        $this->validarEmail($this->email);
    }

    public function __toString(): string {
        return "{$this->nom} ({$this->email}) - Registrat: {$this->dataRegistre->format('Y-m-d')}";
    }

    public function afegirPrestec(Material $material): void {
        $this->materialsPrestat[] = $material;
    }

    public function eliminarPrestec(int $materialId): void {
        foreach ($this->materialsPrestat as $i => $m) {
            if ($m->getId() === $materialId) {
                unset($this->materialsPrestat[$i]);
                $this->materialsPrestat = array_values($this->materialsPrestat);
                return;
            }
        }
    }

    public function getMaterialsPrestat(): array {
        return $this->materialsPrestat;
    }

    public function getNumeroMaterialsPrestat(): int {
        return count($this->materialsPrestat);
    }

    public function getNom(): string {
        return $this->nom;
    }


    // Validación de email
    private function validarEmail(string $email): bool {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new EmailInvalidException("Email invàlid: $email");
        }
        return true;
    }

    // Setter per email (intern, reutilitza validació)
    private function setEmail(string $email): void {
        $this->validarEmail($email);
        $this->email = $email;
    }

    public function getEmail(): string {
        return $this->email;
    }

}
