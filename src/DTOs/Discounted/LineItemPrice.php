<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discounted;

final class LineItemPrice extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'includedDiscounts',
        'value',
    ];

    /**
     * Discount applicable on the Line Item or Custom Line Item.
     */
    public \CommercetoolsSDK\Collections\Discounted\LineItemPortionArray $includedDiscounts;
    public \CommercetoolsSDK\DTOs\TypedMoney $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'includedDiscounts' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->includedDiscounts = new \CommercetoolsSDK\Collections\Discounted\LineItemPortionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Discounted\LineItemPortion::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
