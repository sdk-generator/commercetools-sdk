<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Type;

/**
 * Used by:
 * - TransactionType
 */
enum TransactionEnum: string
{
    case Authorization = 'Authorization';
    case CancelAuthorization = 'CancelAuthorization';
    case Charge = 'Charge';
    case Chargeback = 'Chargeback';
    case Refund = 'Refund';
}
