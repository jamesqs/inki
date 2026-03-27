<?php

namespace App\Modules\Credits\Exceptions;

use RuntimeException;

class InsufficientCreditsException extends RuntimeException
{
    public function __construct(int $required, int $available)
    {
        parent::__construct("Nincs elég kredit. Szükséges: {$required}, elérhető: {$available}.");
    }
}
