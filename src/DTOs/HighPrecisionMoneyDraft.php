<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Draft object to store money as a fraction of the smallest indivisible unit for a specific currency.
 */
final class HighPrecisionMoneyDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'currencyCode',
        'fractionDigits',
        'preciseAmount',
    ];

    protected const array VALIDATION = [
        'fractionDigits' => [
            'maximum' => 20,
            'format' => 'int32',
        ],
    ];

    /**
     * Amount in the smallest indivisible unit of a currency.
     * Format: int64
     */
    public int $centAmount;
    /**
     * A currency code compliant with [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) or a [non-standard currency](ctp:api:type:NonStandardCurrency).
     */
    public string $currencyCode;
    /**
     * Number of fraction digits for a specified high precision money. It must be greater than the default number of fraction digits for the specified currency.
     * Format: int32
     */
    public int $fractionDigits {
        set {
            $this->assigning('fractionDigits', $value);
            $this->fractionDigits = $value;
        }
    }
    /**
     * Amount in 1 / (10 ^ `fractionDigits`) of a currency.
     *
     * `preciseAmount` is represented as 64-bit integers. If this limit is exceeded, a [MoneyOverflow](ctp:api:type:MoneyOverflowError) error will be returned.
     * Format: int64
     */
    public int $preciseAmount;
    /**
     * Determines the type of money used.
     */
    public \CommercetoolsSDK\Enums\MoneyTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'centAmount' => is_int($value) ? $this->centAmount = $value : parent::assignMember($name, $value),
            'currencyCode' => is_string($value) ? $this->currencyCode = $value : parent::assignMember($name, $value),
            'fractionDigits' => is_int($value) ? $this->fractionDigits = $value : parent::assignMember($name, $value),
            'preciseAmount' => is_int($value) ? $this->preciseAmount = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\MoneyTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
