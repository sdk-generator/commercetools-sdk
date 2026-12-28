<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CartState: string
{
    case Active = 'Active';
    case Frozen = 'Frozen';
    case Merged = 'Merged';
    case Ordered = 'Ordered';
}
