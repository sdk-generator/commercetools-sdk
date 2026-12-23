<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum ProductCatalogModel: string
{
    case Classic = 'Classic';
    case InMigration = 'InMigration';
    case Modular = 'Modular';
}
