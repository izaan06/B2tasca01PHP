<?php
namespace Exceptions;

use Exception;

class MaterialNoDisponibleException extends Exception {
    private int $materialId;

    public function __construct(int $materialId, string $message = "") {
        $this->materialId = $materialId;
        parent::__construct($message ?: "Material no disponible: $materialId");
    }

    public function getMaterialId(): int {
        return $this->materialId;
    }

    public function __toString(): string {
        return "MaterialNoDisponibleException: {$this->getMessage()}";
    }
}
