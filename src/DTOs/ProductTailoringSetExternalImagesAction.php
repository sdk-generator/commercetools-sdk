<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\ImageArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringSetExternalImagesAction extends DTO
{
    #[Required]
    public string $action;

    public ImageArray $images;

    public string $sku;

    public bool $staged;

    public int $variantId;
}
