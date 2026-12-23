<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum RecurringOrderState: string
{
    case Active = 'Active';
    case Canceled = 'Canceled';
    case Expired = 'Expired';
    case Failed = 'Failed';
    case Paused = 'Paused';
}
