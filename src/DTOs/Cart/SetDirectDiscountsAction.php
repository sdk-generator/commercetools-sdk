<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetDirectDiscountsAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'discounts',
    ];

    /**
     * - If set, all existing Direct Discounts are replaced.
     *   The discounts apply in the order they are added to the list.
     * - If set to an empty array, all existing Direct Discounts are removed and all affected prices on the Cart or Order are recalculated.
     */
    public \CommercetoolsSDK\Collections\DirectDiscount\DraftArray $discounts;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discounts' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->discounts = new \CommercetoolsSDK\Collections\DirectDiscount\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\DirectDiscount\Draft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
