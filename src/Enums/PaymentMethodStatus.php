<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum PaymentMethodStatus: string
{
    case Active = 'Active';
    case Inactive = 'Inactive';
}
