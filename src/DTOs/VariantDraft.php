<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{VariantDraftAssets, VariantDraftAttributes, VariantDraftImages};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class VariantDraft extends DTO
{
    public VariantDraftAssets $assets;

    public VariantDraftAttributes $attributes;

    public VariantDraftImages $images;

    public string $key;

    #[Required]
    public ProductResourceIdentifier $product;

    public bool $publish;

    public string $sku;
}
