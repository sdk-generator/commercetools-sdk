<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum OrderOrigin: string
{
    case Customer = 'Customer';
    case Merchant = 'Merchant';
    case Quote = 'Quote';
    case RecurringOrder = 'RecurringOrder';
}
