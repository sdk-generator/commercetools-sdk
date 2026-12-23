<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CheckoutPaymentAuthorizationCancelledEventResourceType: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
