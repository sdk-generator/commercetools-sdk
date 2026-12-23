<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CheckoutPaymentCancelAuthorizationFailedEventResourceType: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
