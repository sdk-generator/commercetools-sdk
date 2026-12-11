<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Specifies how an Attribute (or a set of Attributes) should be validated across all variants of a Product:
 *
 * Used by:
 * - AttributeConstraintEnum
 * - AttributeDefinitionDraft.AttributeConstraint
 */
enum ConstraintEnum: string
{
    case CombinationUnique = 'CombinationUnique';
    case None = 'None';
    case SameForAll = 'SameForAll';
    case Unique = 'Unique';
}
