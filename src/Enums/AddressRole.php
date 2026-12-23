<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum AddressRole: string
{
    case Billing = 'Billing';
    case Shipping = 'Shipping';
}
