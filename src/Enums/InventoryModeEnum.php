<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Indicates how Line Items in a Cart are tracked.
 *
 * Used by:
 * - Cart.InventoryMode
 * - CartDraft.InventoryMode
 * - InventoryMode
 * - MyCartDraft.InventoryMode
 * - Order.InventoryMode
 * - OrderImportDraft.InventoryMode
 */
enum InventoryModeEnum: string
{
    case None = 'None';
    case ReserveOnCart = 'ReserveOnCart';
    case ReserveOnOrder = 'ReserveOnOrder';
    case TrackOnly = 'TrackOnly';
}
