<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum Origin: string
{
    case Customer = 'Customer';
    case Merchant = 'Merchant';
    case Quote = 'Quote';
    case RecurringOrder = 'RecurringOrder';
}
