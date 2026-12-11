<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums\Role;

/**
 * Describes how a Channel is used. A Channel can have one or more roles.
 *
 * Used by:
 * - ChannelRoleEnum
 */
enum ChannelEnum: string
{
    case InventorySupply = 'InventorySupply';
    case OrderExport = 'OrderExport';
    case OrderImport = 'OrderImport';
    case Primary = 'Primary';
    case ProductDistribution = 'ProductDistribution';
}
