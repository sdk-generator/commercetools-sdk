<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ShipmentState: string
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
