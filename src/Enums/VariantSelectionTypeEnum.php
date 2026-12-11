<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - ProductVariantSelectionTypeEnum
 */
enum VariantSelectionTypeEnum: string
{
    case Exclusion = 'exclusion';
    case IncludeAllExcept = 'includeAllExcept';
    case IncludeOnly = 'includeOnly';
    case Inclusion = 'inclusion';
}
