<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class VariantSelectionIncludeAllExcept extends \CommercetoolsSDK\DTOs\Product\VariantSelection
{
    public const array REQUIRED_FIELDS = [
        'skus',
        'type',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Non-empty array of SKUs representing Product Variants to be excluded from the Product Selection.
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
