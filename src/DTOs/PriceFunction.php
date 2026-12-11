<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class PriceFunction extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'currencyCode',
        'function',
    ];

    /**
     * A currency code compliant with [ISO 4217](https://en.wikipedia.org/wiki/ISO_4217) or a [non-standard currency](ctp:api:type:NonStandardCurrency).
     */
    public string $currencyCode;
    /**
     * To calculate a Price based on the score, use `+`, `-`, `*` and parentheses. The score is inserted with `x`. The function returns the cent amount.
     *
     * For example, to charge $1.99 for a score of `1`, $3.99 for a score of `2`, \$5.99 for a score of `3` and onwards, the function is: `(200 * x) - 1)`. To charge $4.50, $6.00, and \$7.50 for express shipping, the function is: `(150 * x) + 300`.
     */
    public string $function;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'currencyCode' => is_string($value) ? $this->currencyCode = $value : parent::assignMember($name, $value),
            'function' => is_string($value) ? $this->function = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
