<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class DiscountValueAbsoluteDraft extends \CommercetoolsSDK\DTOs\Product\DiscountValueDraft
{
    public const array REQUIRED_FIELDS = [
        'money',
        'type',
    ];

    /**
     * Money values in different currencies.
     * An absolute Product Discount will match a price only if the array contains a value with the same currency. For example, if it contains 10€ and 15$, the matching € price will be decreased by 10€ and the matching $ price will be decreased by 15$.
     *
     * If the value exceeds the price of a Product Variant, the resulting discounted price is set to `0`.
     *
     * If the array is empty or has multiple values of the same currency, the API returns an [InvalidOperation](ctp:api:type:InvalidOperationError) error.
     */
    public \CommercetoolsSDK\Collections\MoneyArray $money;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'money' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->money = new \CommercetoolsSDK\Collections\MoneyArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Money::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
