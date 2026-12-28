<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringAddExternalImageAction extends DTO
{
    #[Required]
    public string $action;

    #[Required]
    public Image $image;

    public string $sku;

    public bool $staged;

    public int $variantId;
}
