<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\SearchIndexingConfigurationStatus;
use \SDKRuntime\Models\DTO;

final class SearchIndexingConfigurationValues extends DTO
{
    public string $lastModifiedAt;

    public LastModifiedBy $lastModifiedBy;

    public SearchIndexingConfigurationStatus $status;
}
