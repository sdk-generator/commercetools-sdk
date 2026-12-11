<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Base polymorphic money type containing common fields for [Money](ctp:api:type:Money) and [HighPrecisionMoneyDraft](ctp:api:type:HighPrecisionMoneyDraft).
 *
 * - To set money in cent precision, use [Money](ctp:api:type:Money).
 * - To set money in high precision, use [HighPrecisionMoneyDraft](ctp:api:type:HighPrecisionMoneyDraft).
 */
final class TypedMoneyDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'currencyCode',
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
     * Number of fraction digits for a specified money.
     * Format: int32
     */
    public int $fractionDigits {
        set {
            $this->assigning('fractionDigits', $value);
            $this->fractionDigits = $value;
        }
    }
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
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\MoneyTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
