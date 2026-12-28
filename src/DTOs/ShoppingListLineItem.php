<?php
declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

use \CommercetoolsSDK\Collections\LocalizedString;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ShoppingListLineItem extends DTO
{
    #[Required]
    public string $addedAt;

    public CustomFields $custom;

    public string $deactivatedAt;

    #[Required]
    public string $id;

    #[Pattern('^[a-zA-Z0-9_-]'), Length(min: 2, max: 256)]
    public string $key;

    #[Required]
    public LocalizedString $name;

    #[Required]
    public string $productId;

    public LocalizedString $productSlug;

    #[Required]
    public ProductTypeReference $productType;

    #[Required]
    public bool $published;

    #[Required]
    public int $quantity;

    public ProductVariant $variant;

    public int $variantId;
}
