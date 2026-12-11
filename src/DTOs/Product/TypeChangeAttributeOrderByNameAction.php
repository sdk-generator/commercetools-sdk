<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TypeChangeAttributeOrderByNameAction extends \CommercetoolsSDK\DTOs\Product\TypeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'attributeNames',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Names of Attributes to reorder. This array must include all Attributes currently present on a ProductType in a different order.
     */
    public \TypedArray\StringArray $attributeNames;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributeNames' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->attributeNames = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
