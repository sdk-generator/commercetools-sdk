<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CheckoutOrderCreationFailedEventResourceType: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
