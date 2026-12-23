<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CheckoutPaymentChargedEventResourceType: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
