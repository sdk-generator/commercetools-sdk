<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - OrderSearchSortMode
 * - SearchSortMode
 */
enum SearchSortModeEnum: string
{
    case Avg = 'avg';
    case Max = 'max';
    case Min = 'min';
    case Sum = 'sum';
}
