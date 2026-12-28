<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringSetImageLabelAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public string $imageUrl;

    public string $label;

    public string $sku;

    public bool $staged;

    public int $variantId;
}
