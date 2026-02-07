<?php

namespace App\Enum;

enum OperationType: string
{
    case IN = 'przyjęcie';
    case OUT = 'wydanie';
}
