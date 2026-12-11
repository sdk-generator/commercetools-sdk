<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Search;

class QueryExpressionValue extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'field',
    ];

    /**
     * Format: double
     */
    public float $boost;
    public string $field;
    public \CommercetoolsSDK\Enums\FieldTypeEnum $fieldType;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'boost' => is_float($value) ? $this->boost = $value : parent::assignMember($name, $value),
            'field' => is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            'fieldType' => is_string($value) ? $this->fieldType = \CommercetoolsSDK\Enums\FieldTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
