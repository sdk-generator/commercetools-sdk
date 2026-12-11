<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Cart;

final class SetCartTotalTaxAction extends \CommercetoolsSDK\DTOs\Cart\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'externalTotalGross',
    ];

    /**
     * Set if the `externalTotalGross` price is a sum of portions with different tax rates.
     */
    public \CommercetoolsSDK\Collections\TaxPortionDraftArray $externalTaxPortions;
    public \CommercetoolsSDK\DTOs\Money $externalTotalGross;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'externalTaxPortions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->externalTaxPortions = new \CommercetoolsSDK\Collections\TaxPortionDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\TaxPortionDraft::class)) : parent::assignMember($name, $value),
            'externalTotalGross' => $value instanceof \stdClass ? $this->externalTotalGross = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
