<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Discounted;

final class LineItemPriceDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'includedDiscounts',
        'value',
    ];

    /**
     * Discounts to be applied.
     */
    public \CommercetoolsSDK\Collections\Discounted\LineItemPortionDraftArray $includedDiscounts;
    public \CommercetoolsSDK\DTOs\Money $value;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'includedDiscounts' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->includedDiscounts = new \CommercetoolsSDK\Collections\Discounted\LineItemPortionDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Discounted\LineItemPortionDraft::class)) : parent::assignMember($name, $value),
            'value' => $value instanceof \stdClass ? $this->value = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
