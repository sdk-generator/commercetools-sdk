<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

/**
 * Contains all the tailored information of a Product.
 */
final class TailoringData extends \SDKGenerator\Runtime\DTO
{
    /**
     * Attributes of the tailored Product.
     * If available, these Attributes are selectively merged into the `attributes` of the corresponding [Product](ctp:api:type:Product). If the Product contains an Attribute with the same `name`, then its `value` is overwritten. Otherwise, the Attribute and its `value` are added to the Product.
     */
    public \CommercetoolsSDK\Collections\Product\TailoringAttributeArray $attributes;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaDescription;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaKeywords;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaTitle;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
    /**
     * Tailored Variants of the Product.
     */
    public \CommercetoolsSDK\Collections\Product\VariantTailoringArray $variants;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\Product\TailoringAttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\TailoringAttribute::class)) : parent::assignMember($name, $value),
            'variants' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->variants = new \CommercetoolsSDK\Collections\Product\VariantTailoringArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\VariantTailoring::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
