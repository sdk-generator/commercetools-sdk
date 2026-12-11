<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Variant;

/**
 * A Variant with its requested Attributes and lightweight availability information.
 */
final class AttributesVariant extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'attributes',
        'id',
    ];

    /**
     * Requested [Attributes](ctp:api:type:Attribute) of the Variant.
     * Only Variant-level Attributes that exist on this Variant and were requested via `filter[attributes]` are included.
     */
    public \CommercetoolsSDK\Collections\AttributeArray $attributes;
    public \CommercetoolsSDK\DTOs\Variant\AttributesAvailability $availability;
    /**
     * Unique identifier of the [Variant](ctp:api:type:Variant).
     */
    public string $id;
    /**
     * Key of the [Variant](ctp:api:type:Variant).
     */
    public string $key;
    /**
     * SKU of the [Variant](ctp:api:type:Variant).
     */
    public string $sku;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributes' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->attributes = new \CommercetoolsSDK\Collections\AttributeArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute::class)) : parent::assignMember($name, $value),
            'availability' => $value instanceof \stdClass ? $this->availability = new \CommercetoolsSDK\DTOs\Variant\AttributesAvailability($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'sku' => is_string($value) ? $this->sku = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
