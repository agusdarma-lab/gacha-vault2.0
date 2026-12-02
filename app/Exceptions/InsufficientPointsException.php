<?php

namespace App\Exceptions;

class InsufficientPointsException extends DomainException
{
    public function __construct(string $message = 'Poin kamu belum cukup untuk aksi ini.')
    {
        parent::__construct($message);
    }
}
