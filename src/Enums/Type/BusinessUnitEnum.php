<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Type;

/**
 * The type of the Business Unit indicating its position in a hierarchy.
 *
 * Used by:
 * - BusinessUnitType
 */
enum BusinessUnitEnum: string
{
    case Company = 'Company';
    case Division = 'Division';
}
