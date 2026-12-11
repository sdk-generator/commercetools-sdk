<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Used by:
 * - ProductSearchIndexingMode
 * - ProjectChangeProductSearchIndexingEnabledAction.Mode
 */
enum SearchIndexingModeEnum: string
{
    case ProductProjectionsSearch = 'ProductProjectionsSearch';
    case ProductsSearch = 'ProductsSearch';
}
