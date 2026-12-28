<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\VariantBulkUpdateFailResultStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantBulkUpdateSuccessResult extends DTO
{
    public string $id;

    public string $key;

    #[Required]
    public VariantBulkUpdateFailResultStatus $status;

    #[Required]
    public VariantBulkUpdateResource $resource;
}
