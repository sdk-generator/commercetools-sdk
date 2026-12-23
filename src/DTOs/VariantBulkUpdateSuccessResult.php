<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Enums\VariantBulkUpdateSuccessResultStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantBulkUpdateSuccessResult extends DTO
{
    public string $id;

    public string $key;

    #[Required]
    public VariantBulkUpdateSuccessResultStatus $status;

    #[Required]
    public VariantBulkUpdateResource $resource;
}
