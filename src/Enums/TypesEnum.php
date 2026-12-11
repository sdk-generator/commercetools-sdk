<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - FacetTypes
 */
enum TypesEnum: string
{
    case Filter = 'filter';
    case Range = 'range';
    case Terms = 'terms';
}
