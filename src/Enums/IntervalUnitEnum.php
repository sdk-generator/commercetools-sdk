<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Supported interval units for [Recurrence Policies](ctp:api:type:RecurrencePolicy) which are used in [Recurring Orders](ctp:api:type:RecurringOrder).
 *
 * Used by:
 * - IntervalUnit
 */
enum IntervalUnitEnum: string
{
    case Days = 'Days';
    case Months = 'Months';
    case Weeks = 'Weeks';
}
