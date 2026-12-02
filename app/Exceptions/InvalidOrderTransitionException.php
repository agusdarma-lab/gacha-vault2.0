<?php

namespace App\Exceptions;

use App\Enums\OrderStatus;

class InvalidOrderTransitionException extends DomainException
{
    public function __construct(public readonly OrderStatus $from, public readonly OrderStatus $to, ?string $message = null)
    {
        parent::__construct($message ?? 'Pesanan berstatus "'.$from->label().'" tidak bisa diubah menjadi "'.$to->label().'".');
    }
}
