<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CartOrigin: string
{
    case Customer = 'Customer';
    case Merchant = 'Merchant';
    case Quote = 'Quote';
    case RecurringOrder = 'RecurringOrder';
}
