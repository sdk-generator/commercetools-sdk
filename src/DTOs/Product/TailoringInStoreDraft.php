<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

/**
 * Contains all the tailored information of a Product for a specific Store.
 */
final class TailoringInStoreDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'product',
    ];

    /**
     * Attributes of the tailored Product.
     * If provided, these Attributes are selectively merged into the `attributes` of the corresponding [Product](ctp:api:type:Product). If the Product contains an Attribute with the same `name`, then its `value` is overwritten. Otherwise, the Attribute and its `value` are added to the Product.
     */
    public \CommercetoolsSDK\Collections\Product\TailoringAttributeArray $attributes;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * User-defined unique identifier of the ProductTailoring.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaDescription;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaKeywords;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaTitle;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\DTOs\Product\ResourceIdentifier $product;
    /**
     * Whether the ProductTailoring is published immediately.
     */
    public bool $publish;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
    /**
     * Tailored Variants of the Product.
     */
    public \CommercetoolsSDK\Collections\Product\VariantTailoringDraftArray $variants;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\Product\TailoringAttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\TailoringAttribute::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'publish' => is_bool($value) ? $this->publish = $value : parent::assignMember($name, $value),
            'variants' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->variants = new \CommercetoolsSDK\Collections\Product\VariantTailoringDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\VariantTailoringDraft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
