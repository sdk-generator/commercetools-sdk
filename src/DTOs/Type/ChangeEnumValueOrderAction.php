<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Type;

final class ChangeEnumValueOrderAction extends \CommercetoolsSDK\DTOs\Type\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'fieldName',
        'keys',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `name` of the [FieldDefinition](ctp:api:type:FieldDefinition) to update.
     */
    public string $fieldName;
    /**
     * Must match the set of `key`s of the EnumValues in the FieldDefinition (apart from their order).
     */
    public \TypedArray\StringArray $keys;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fieldName' => is_string($value) ? $this->fieldName = $value : parent::assignMember($name, $value),
            'keys' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->keys = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
