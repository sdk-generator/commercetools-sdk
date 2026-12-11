<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\State;

/**
 * Indicates the payment status for the Order.
 *
 * Used by:
 * - PaymentState
 */
enum PaymentEnum: string
{
    case BalanceDue = 'BalanceDue';
    case CreditOwed = 'CreditOwed';
    case Failed = 'Failed';
    case Paid = 'Paid';
    case Pending = 'Pending';
}
