<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum AttributeConstraint: string
{
    case CombinationUnique = 'CombinationUnique';
    case None = 'None';
    case SameForAll = 'SameForAll';
    case Unique = 'Unique';
}
