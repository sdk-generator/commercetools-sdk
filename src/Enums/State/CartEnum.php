<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\State;

/**
 * Indicates the current status of a Cart.
 *
 * Used by:
 * - Cart.CartState
 * - CartState
 */
enum CartEnum: string
{
    case Active = 'Active';
    case Frozen = 'Frozen';
    case Merged = 'Merged';
    case Ordered = 'Ordered';
}
