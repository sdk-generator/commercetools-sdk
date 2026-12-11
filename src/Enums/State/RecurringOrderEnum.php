<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\State;

/**
 * Indicates the state of the [RecurringOrder](ctp:api:type:RecurringOrder).
 *
 * Used by:
 * - RecurringOrderState
 */
enum RecurringOrderEnum: string
{
    case Active = 'Active';
    case Canceled = 'Canceled';
    case Expired = 'Expired';
    case Failed = 'Failed';
    case Paused = 'Paused';
}
