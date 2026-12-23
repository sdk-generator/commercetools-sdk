<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum PaymentState: string
{
    case BalanceDue = 'BalanceDue';
    case CreditOwed = 'CreditOwed';
    case Failed = 'Failed';
    case Paid = 'Paid';
    case Pending = 'Pending';
}
