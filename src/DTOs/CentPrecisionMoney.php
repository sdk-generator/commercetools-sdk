<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Object that stores money in cent amounts of a specific currency.
 */
final class CentPrecisionMoney extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'centAmount',
        'currencyCode',
        'fractionDigits',
        'type',
    ];

    protected const array VALIDATION = [
        'fractionDigits' => [
            'maximum' => 3,
            'format' => 'int32',
        ],
    ];

    /**
     * Amount in the smallest indivisible unit of a currency, such as:
     *
     * * Cents for EUR and USD, pence for GBP, or centime for CHF (5 CHF is specified as `500`).
     * * The value in the major unit for currencies without minor units, like JPY (5 JPY is specified as `5`).
     *
     * `centAmount` is represented as 64-bit integers. If this limit is exceeded, a [MoneyOverflow](ctp:api:type:MoneyOverflowError) error will be returned.
     * Format: int64
     */
    public int $centAmount;
    /**
     * A currency code compliant with [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) or a [non-standard currency](ctp:api:type:NonStandardCurrency).
     */
    public string $currencyCode;
    /**
     * The number of default fraction digits for the given currency, like `2` for EUR or `0` for JPY.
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
            'centAmount' => is_int($value) ? $this->centAmount = $value : parent::assignMember($name, $value),
            'currencyCode' => is_string($value) ? $this->currencyCode = $value : parent::assignMember($name, $value),
            'fractionDigits' => is_int($value) ? $this->fractionDigits = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \CommercetoolsSDK\Enums\MoneyTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
