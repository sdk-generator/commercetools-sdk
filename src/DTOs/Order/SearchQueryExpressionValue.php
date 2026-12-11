<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

class SearchQueryExpressionValue extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'field',
    ];

    protected const array VALIDATION = [
        'boost' => [
            'format' => 'int32',
        ],
    ];

    /**
     * Format: int32
     */
    public int $boost {
        set {
            $this->assigning('boost', $value);
            $this->boost = $value;
        }
    }
    public \CommercetoolsSDK\Enums\SearchCustomTypeEnum $customType;
    public string $field;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'boost' => is_int($value) ? $this->boost = $value : parent::assignMember($name, $value),
            'customType' => is_string($value) ? $this->customType = \CommercetoolsSDK\Enums\SearchCustomTypeEnum::from($value) : parent::assignMember($name, $value),
            'field' => is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
