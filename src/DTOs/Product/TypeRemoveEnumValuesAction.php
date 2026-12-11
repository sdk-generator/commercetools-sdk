<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TypeRemoveEnumValuesAction extends \CommercetoolsSDK\DTOs\Product\TypeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'attributeName',
        'keys',
    ];

    protected const array VALIDATION = [
        'attributeName' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Name of the AttributeDefinition to update.
     */
    public string $attributeName {
        set {
            $this->assigning('attributeName', $value);
            $this->attributeName = $value;
        }
    }
    /**
     * Keys of [AttributeEnumType](ctp:api:type:AttributeEnumType) or [AttributeLocalizedEnumType](ctp:api:type:AttributeLocalizedEnumType) to remove.
     */
    public \TypedArray\StringArray $keys;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributeName' => is_string($value) ? $this->attributeName = $value : parent::assignMember($name, $value),
            'keys' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->keys = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
