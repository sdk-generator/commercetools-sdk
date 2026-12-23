<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ProductTailoringSetExternalImagesActionImages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringSetExternalImagesAction extends DTO
{
    #[Required]
    public string $action;

    public ProductTailoringSetExternalImagesActionImages $images;

    public string $sku;

    public bool $staged;

    public int $variantId;
}
