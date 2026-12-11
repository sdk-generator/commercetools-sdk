<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Indicates how a Line Item was added to a Cart.
 *
 * Used by:
 * - LineItem.LineItemMode
 * - LineItemMode
 */
enum ModeEnum: string
{
    case GiftLineItem = 'GiftLineItem';
    case Standard = 'Standard';
}
