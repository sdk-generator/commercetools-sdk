<?php

declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

/**
 * The current indexing status of Business Unit Search.
 *
 * Used by:
 * - BusinessUnitIndexingStatus
 * - CustomerIndexingStatus
 */
enum IndexingStatusEnum: string
{
    case Failed = 'Failed';
    case Indexing = 'Indexing';
    case Ready = 'Ready';
    case Scheduled = 'Scheduled';
}
