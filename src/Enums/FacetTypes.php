<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum FacetTypes: string
{
    case Filter = 'filter';
    case Range = 'range';
    case Terms = 'terms';
}
