<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductLegacySetSkuAction extends DTO
{
    #[Required]
    public string $action;

    public string $sku;

    #[Required]
    public int $variantId;
}
