<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Type;

final class ChangeInputHintAction extends \CommercetoolsSDK\DTOs\Type\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'fieldName',
        'inputHint',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `name` of the [Field Definition](ctp:api:type:FieldDefinition) to update.
     */
    public string $fieldName;
    public \CommercetoolsSDK\Enums\InputHintEnum $inputHint;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fieldName' => is_string($value) ? $this->fieldName = $value : parent::assignMember($name, $value),
            'inputHint' => is_string($value) ? $this->inputHint = \CommercetoolsSDK\Enums\InputHintEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
