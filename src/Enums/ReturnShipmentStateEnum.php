<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - ReturnShipmentState
 */
enum ReturnShipmentStateEnum: string
{
    case Advised = 'Advised';
    case BackInStock = 'BackInStock';
    case Returned = 'Returned';
    case Unusable = 'Unusable';
}
