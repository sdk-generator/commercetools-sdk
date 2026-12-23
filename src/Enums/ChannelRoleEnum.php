<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ChannelRoleEnum: string
{
    case InventorySupply = 'InventorySupply';
    case OrderExport = 'OrderExport';
    case OrderImport = 'OrderImport';
    case Primary = 'Primary';
    case ProductDistribution = 'ProductDistribution';
}
