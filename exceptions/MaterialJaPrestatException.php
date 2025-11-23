<?php
namespace Exceptions;

use Exception;

class MaterialJaPrestatException extends Exception
{
    private int $materialId;

    public function __construct(int $materialId, string $message = "")
    {
        $this->materialId = $materialId;
        parent::__construct($message ?: "Material ja prestat: $materialId");
    }

    public function getMaterialId(): int
    {
        return $this->materialId;
    }

    public function __toString(): string
    {
        return "MaterialJaPrestatException: {$this->getMessage()}";
    }
}
