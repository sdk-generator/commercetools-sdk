<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - Cart.ShippingMode
 * - CartDraft.ShippingMode
 * - MyCartDraft.ShippingMode
 * - Order.ShippingMode
 * - ShippingMode
 */
enum ShippingModeEnum: string
{
    case Multiple = 'Multiple';
    case Single = 'Single';
}
