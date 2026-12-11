<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Indicates the role of an address.
 *
 * Used by:
 * - AddressRole
 */
enum AddressRoleEnum: string
{
    case Billing = 'Billing';
    case Shipping = 'Shipping';
}
