<?php

namespace App\Exceptions;

class ItemUnavailableException extends DomainException
{
    public function __construct(string $message = 'Barang ini sudah tidak tersedia. Mungkin sudah dipesan petualang lain.')
    {
        parent::__construct($message);
    }
}
