<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum TransactionType: string
{
    case Authorization = 'Authorization';
    case CancelAuthorization = 'CancelAuthorization';
    case Charge = 'Charge';
    case Chargeback = 'Chargeback';
    case Refund = 'Refund';
}
