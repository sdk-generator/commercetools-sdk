<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\State;

/**
 * Indicates the state of the Order.
 *
 * Used by:
 * - OrderFromCartDraft.OrderState
 * - OrderFromQuoteDraft.OrderState
 * - OrderImportDraft.OrderState
 * - OrderState
 */
enum OrderEnum: string
{
    case Cancelled = 'Cancelled';
    case Complete = 'Complete';
    case Confirmed = 'Confirmed';
    case Open = 'Open';
}
