<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\CustomerIndexingStatus;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class CustomerSearchIndexingStatusResponse extends DTO
{
    public string $lastModifiedAt;

    #[Format('int32')]
    public int $retryCount;

    public string $startedAt;

    public CustomerIndexingProgress $states;

    #[Required]
    public CustomerIndexingStatus $status;
}
