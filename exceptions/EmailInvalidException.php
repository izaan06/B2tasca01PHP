<?php
namespace Exceptions;

use Exception;

class EmailInvalidException extends Exception
{
    public function __toString(): string
    {
        return "EmailInvalidException: {$this->getMessage()}";
    }
}
