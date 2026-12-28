<?php
declare(strict_types=1);

namespace CommercetoolsSDK\Enums;

enum SearchIndexingConfigurationStatus: string
{
    case Activated = 'Activated';
    case Deactivated = 'Deactivated';
    case Indexing = 'Indexing';
}
