<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TailoringCreatedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'product',
        'published',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'store',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Attributes of the tailored Product.
     * If available, these Attributes are selectively merged into the `attributes` of the corresponding [Product](ctp:api:type:Product). If the Product contains an Attribute with the same `name`, then its `value` is overwritten. Otherwise, the Attribute and its `value` are added to the Product.
     */
    public \CommercetoolsSDK\Collections\Product\TailoringAttributeArray $attributes;
    public \CommercetoolsSDK\DTOs\LocalizedString $description;
    /**
     * User-defined unique identifier of the Product Tailoring.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaDescription;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaKeywords;
    public \CommercetoolsSDK\DTOs\LocalizedString $metaTitle;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    public \CommercetoolsSDK\DTOs\Product\Reference $product;
    /**
     * User-defined unique identifier of the Product this Product Tailoring belongs to.
     */
    public string $productKey;
    /**
     * Whether the ProductTailoring is published.
     */
    public bool $published;
    public \CommercetoolsSDK\DTOs\LocalizedString $slug;
    public \CommercetoolsSDK\DTOs\Store\KeyReference $store;
    /**
     * The variants of the [Product Tailoring](ctp:api:type:ProductTailoring) at the time of creation.
     */
    public \CommercetoolsSDK\Collections\Product\VariantTailoringArray $variants;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\Product\TailoringAttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\TailoringAttribute::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'productKey' => is_string($value) ? $this->productKey = $value : parent::assignMember($name, $value),
            'published' => is_bool($value) ? $this->published = $value : parent::assignMember($name, $value),
            'store' => $value instanceof \stdClass ? $this->store = new \CommercetoolsSDK\DTOs\Store\KeyReference($value) : parent::assignMember($name, $value),
            'variants' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->variants = new \CommercetoolsSDK\Collections\Product\VariantTailoringArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Product\VariantTailoring::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
