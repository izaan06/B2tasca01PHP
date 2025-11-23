<?php
namespace Exceptions;

use Exception;

class UsuariNoTrobatException extends Exception
{
    public function __toString(): string
    {
        return "UsuariNoTrobatException: {$this->getMessage()}";
    }
}
