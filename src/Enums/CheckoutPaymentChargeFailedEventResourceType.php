<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CheckoutPaymentChargeFailedEventResourceType: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
