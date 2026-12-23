<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum OrderSearchSortMode: string
{
    case Avg = 'avg';
    case Max = 'max';
    case Min = 'min';
    case Sum = 'sum';
}
