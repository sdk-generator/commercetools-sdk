<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - OrderSearchMatchType
 * - SearchMatchType
 */
enum SearchMatchTypeEnum: string
{
    case All = 'all';
    case Any = 'any';
}
