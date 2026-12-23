<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\VariantBulkUpdateFailResultErrors;
use \CommercetoolsSDK\Enums\Status3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantBulkUpdateFailResult extends DTO
{
    public string $id;

    public string $key;

    #[Required]
    public Status3 $status;

    #[Required]
    public VariantBulkUpdateFailResultErrors $errors;
}
