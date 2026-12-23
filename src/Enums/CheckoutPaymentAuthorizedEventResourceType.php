<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum CheckoutPaymentAuthorizedEventResourceType: string
{
    case Checkout = 'checkout';
    case ImportApi = 'import-api';
}
