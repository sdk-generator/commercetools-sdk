<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Field;

/**
 * Defines a [Custom Field](/api/projects/custom-fields) and its meta-information.
 * This FieldDefinition is similar to an [AttributeDefinition](ctp:api:type:AttributeDefinition) of [Product Types](/api/projects/productTypes).
 */
final class Definition extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'label',
        'name',
        'required',
        'type',
    ];

    protected const array VALIDATION = [
        'name' => [
            'minLength' => 2,
            'maxLength' => 36,
            'pattern' => '^[A-Za-z0-9_-]+$',
        ],
    ];

    /**
     * Defines the visual representation of the field in user interfaces like the Merchant Center.
     * It is only relevant for string-based [FieldTypes](ctp:api:type:FieldType) like [CustomFieldStringType](ctp:api:type:CustomFieldStringType) and [CustomFieldLocalizedStringType](ctp:api:type:CustomFieldLocalizedStringType).
     */
    public \CommercetoolsSDK\Enums\InputHintEnum $inputHint;
    public \CommercetoolsSDK\DTOs\LocalizedString $label;
    /**
     * Name of the Custom Field to define.
     * Must be unique for a given [ResourceTypeId](ctp:api:type:ResourceTypeId).
     * If a FieldDefinition with the same `name` is defined in another [Type](ctp:api:type:Type) for the same [ResourceTypeId](ctp:api:type:ResourceTypeId), then both FieldDefinitions must have the same `type`.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    /**
     * Defines whether the field is required to have a value.
     */
    public bool $required;
    public \CommercetoolsSDK\DTOs\Field\Type $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'inputHint' => is_string($value) ? $this->inputHint = \CommercetoolsSDK\Enums\InputHintEnum::from($value) : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'required' => is_bool($value) ? $this->required = $value : parent::assignMember($name, $value),
            'type' => $value instanceof \stdClass ? $this->type = new \CommercetoolsSDK\DTOs\Field\Type($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
