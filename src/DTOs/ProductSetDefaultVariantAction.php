<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductSetDefaultVariantAction extends DTO
{
    #[Required]
    public string $action;

    public bool $staged;

    public VariantResourceIdentifier $variant;
}
