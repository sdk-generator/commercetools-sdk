<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Indicates the shipment status of the Order.
 *
 * Used by:
 * - ShipmentState
 */
enum ShipmentStateEnum: string
{
    case Backorder = 'Backorder';
    case Canceled = 'Canceled';
    case Delayed = 'Delayed';
    case Delivered = 'Delivered';
    case Partial = 'Partial';
    case Pending = 'Pending';
    case Ready = 'Ready';
    case Shipped = 'Shipped';
}
