<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Product;

final class DiscountValueAbsolute extends \CommercetoolsSDK\DTOs\Product\DiscountValue
{
    public const array REQUIRED_FIELDS = [
        'money',
        'type',
    ];

    /**
     * Money values in different currencies. An absolute [ProductDiscount](ctp:api:type:ProductDiscount) will only match a price if this array contains a value with the same currency. For example, if it contains 10€ and 15$, the matching € price will be decreased by 10€ and the matching $ price will be decreased by 15\$.
     */
    public \CommercetoolsSDK\Collections\CentPrecisionMoneyArray $money;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'money' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->money = new \CommercetoolsSDK\Collections\CentPrecisionMoneyArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\CentPrecisionMoney::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
