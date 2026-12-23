<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTO;

use \CommercetoolsSDK\Enums\Status;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantBulkUpdateSuccessResult extends DTO
{
    public string $id;

    public string $key;

    #[Required]
    public Status $status;

    #[Required]
    public VariantBulkUpdateResource $resource;
}
