<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum TermFacetResultType: string
{
    case Boolean = 'boolean';
    case Date = 'date';
    case Datetime = 'datetime';
    case Number = 'number';
    case Text = 'text';
    case Time = 'time';
}
