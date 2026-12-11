<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discount;

final class OnTotalPrice extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'discountedAmount',
        'includedDiscounts',
    ];

    public \CommercetoolsSDK\DTOs\TypedMoney $discountedAmount;
    public \CommercetoolsSDK\DTOs\TypedMoney $discountedGrossAmount;
    public \CommercetoolsSDK\DTOs\TypedMoney $discountedNetAmount;
    /**
     * Discounts that impact the total price of the Cart or Order.
     */
    public \CommercetoolsSDK\Collections\Discounted\TotalPricePortionArray $includedDiscounts;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'includedDiscounts' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->includedDiscounts = new \CommercetoolsSDK\Collections\Discounted\TotalPricePortionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Discounted\TotalPricePortion::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
