<?php

namespace App\Enums;

enum SharedItemStatus: string
{
    case Pending = 'pending';
    case Active  = 'active';
    case Revoked = 'revoked';
}
