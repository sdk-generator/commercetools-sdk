<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

class TypedMoney extends \CommercetoolsSDK\DTOs\Money
{
    public const array REQUIRED_FIELDS = [
        'centAmount',
        'currencyCode',
        'fractionDigits',
        'type',
    ];

    protected const array VALIDATION = [
        'fractionDigits' => [
            'maximum' => 20,
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Number of digits after the decimal separator.
     *
     * * For [CentPrecisionMoney](ctp:api:type:CentPrecisionMoney), it is equal to the default number of fraction digits for a currency.
     * * For [HighPrecisionMoney](ctp:api:type:HighPrecisionMoney), it is greater than the default number of fraction digits for a currency.
     * Format: int32
     */
    public int $fractionDigits {
        set {
            $this->assigning('fractionDigits', $value);
            $this->fractionDigits = $value;
        }
    }
    public \CommercetoolsSDK\Enums\MoneyTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fractionDigits' => is_int($value) ? $this->fractionDigits = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\MoneyTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
