<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductChangeMasterVariantAction extends DTO
{
    #[Required]
    public string $action;

    public string $sku;

    public bool $staged;

    public int $variantId;
}
