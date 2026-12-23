<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    ProductTailoringAddVariantActionAssets, ProductTailoringAddVariantActionAttributes,
    ProductTailoringAddVariantActionImages
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringAddVariantAction extends DTO
{
    #[Required]
    public string $action;

    public ProductTailoringAddVariantActionAssets $assets;

    public ProductTailoringAddVariantActionAttributes $attributes;

    public int $id;

    public ProductTailoringAddVariantActionImages $images;

    public string $sku;

    public bool $staged;
}
