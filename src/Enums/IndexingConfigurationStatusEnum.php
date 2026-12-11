<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * Status of resource indexing.
 *
 * Used by:
 * - SearchIndexingConfigurationStatus
 */
enum IndexingConfigurationStatusEnum: string
{
    case Activated = 'Activated';
    case Deactivated = 'Deactivated';
    case Indexing = 'Indexing';
}
