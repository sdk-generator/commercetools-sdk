<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum AttributeConstraintEnum: string
{
    case CombinationUnique = 'CombinationUnique';
    case None = 'None';
    case SameForAll = 'SameForAll';
    case Unique = 'Unique';
}
