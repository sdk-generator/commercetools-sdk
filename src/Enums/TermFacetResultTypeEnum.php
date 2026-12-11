<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Data type to which the facet is applied.
 *
 * Used by:
 * - TermFacetResultType
 */
enum TermFacetResultTypeEnum: string
{
    case Boolean = 'boolean';
    case Date = 'date';
    case Datetime = 'datetime';
    case Number = 'number';
    case Text = 'text';
    case Time = 'time';
}
