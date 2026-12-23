<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantBulkUpdateResource extends DTO
{
    #[Required]
    public string $id;

    #[Required]
    public int $version;
}
