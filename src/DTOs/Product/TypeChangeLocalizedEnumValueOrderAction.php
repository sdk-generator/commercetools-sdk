<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class TypeChangeLocalizedEnumValueOrderAction extends \CommercetoolsSDK\DTOs\Product\TypeUpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'attributeName',
        'values',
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
     * Values must be equal to the values of the Attribute enum values (except for the order). If not, an [EnumValuesMustMatch](ctp:api:type:EnumValuesMustMatchError) error is returned.
     */
    public \CommercetoolsSDK\Collections\Attribute\LocalizedEnumValueArray $values;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'attributeName' => is_string($value) ? $this->attributeName = $value : parent::assignMember($name, $value),
            'values' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->values = new \CommercetoolsSDK\Collections\Attribute\LocalizedEnumValueArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Attribute\LocalizedEnumValue::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
