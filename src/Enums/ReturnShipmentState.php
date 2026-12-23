<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ReturnShipmentState: string
{
    case Advised = 'Advised';
    case BackInStock = 'BackInStock';
    case Returned = 'Returned';
    case Unusable = 'Unusable';
}
