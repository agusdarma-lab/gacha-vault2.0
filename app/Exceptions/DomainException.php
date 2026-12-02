<?php

namespace App\Exceptions;

use RuntimeException;

class DomainException extends RuntimeException
{
    public function __construct(string $message = 'Permintaan tidak dapat diproses.')
    {
        parent::__construct($message);
    }
}
