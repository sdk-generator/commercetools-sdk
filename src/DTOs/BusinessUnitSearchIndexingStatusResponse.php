<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\BusinessUnitIndexingStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class BusinessUnitSearchIndexingStatusResponse extends DTO
{
    public string $lastModifiedAt;

    #[Format('int32')]
    public int $retryCount;

    public string $startedAt;

    public BusinessUnitIndexingProgress $states;

    #[Required]
    public BusinessUnitIndexingStatus $status;
}
