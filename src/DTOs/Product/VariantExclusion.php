<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

/**
 * Defines the Product Variants that are excluded from a Product Selection with `IndividualExclusion` [ProductSelectionMode](ctp:api:type:ProductSelectionMode). Product Variants not listed remain available in the Product Selection.
 */
final class VariantExclusion extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'skus',
    ];

    /**
     * Non-empty array of SKUs representing Product Variants to be excluded from the Product Selection with `IndividualExclusion` [ProductSelectionMode](ctp:api:type:ProductSelectionMode).
     */
    public \TypedArray\StringArray $skus;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'skus' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->skus = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
