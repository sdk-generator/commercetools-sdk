<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Determines the type of money used.
 *
 * Used by:
 * - CentPrecisionMoneyDraft.Type
 * - HighPrecisionMoneyDraft.Type
 * - MoneyType
 * - TypedMoneyDraft.Type
 */
enum MoneyTypeEnum: string
{
    case CentPrecision = 'centPrecision';
    case HighPrecision = 'highPrecision';
}
