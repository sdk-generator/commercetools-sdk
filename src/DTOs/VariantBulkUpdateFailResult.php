<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ErrorObjectArray;
use \CommercetoolsSDK\Enums\VariantBulkUpdateFailResultStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantBulkUpdateFailResult extends DTO
{
    public string $id;

    public string $key;

    #[Required]
    public VariantBulkUpdateFailResultStatus $status;

    #[Required]
    public ErrorObjectArray $errors;
}
