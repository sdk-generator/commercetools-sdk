<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\{
    LocalizedString, ProductTailoringCreatedMessagePayloadAttributes, ProductTailoringCreatedMessagePayloadVariants
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ProductTailoringCreatedMessagePayload extends DTO
{
    #[Required]
    public string $type;

    public ProductTailoringCreatedMessagePayloadAttributes $attributes;

    public LocalizedString $description;

    public string $key;

    public LocalizedString $metaDescription;

    public LocalizedString $metaKeywords;

    public LocalizedString $metaTitle;

    public LocalizedString $name;

    #[Required]
    public ProductReference $product;

    public string $productKey;

    #[Required]
    public bool $published;

    public LocalizedString $slug;

    #[Required]
    public StoreKeyReference $store;

    public ProductTailoringCreatedMessagePayloadVariants $variants;
}
