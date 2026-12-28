<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{AssetDraftArray, ImageArray, ProductTailoringAttributeArray};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringAddVariantAction extends DTO
{
    #[Required]
    public string $action;

    public AssetDraftArray $assets;

    public ProductTailoringAttributeArray $attributes;

    public int $id;

    public ImageArray $images;

    public string $sku;

    public bool $staged;
}
