<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Determines how Product Variants are managed in the Project.
 *
 * Used by:
 * - ProductCatalogModel
 * - Project.ProductCatalogModel
 */
enum CatalogModelEnum: string
{
    case Classic = 'Classic';
    case InMigration = 'InMigration';
    case Modular = 'Modular';
}
