<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum EventSubscriptionResourceTypeId: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
