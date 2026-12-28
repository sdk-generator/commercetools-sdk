<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum AttributeDefinitionDraftAttributeConstraint: string
{
    case CombinationUnique = 'CombinationUnique';
    case None = 'None';
    case SameForAll = 'SameForAll';
    case Unique = 'Unique';
}
