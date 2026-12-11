<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Taxed;

final class PriceDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'taxPortions',
        'totalGross',
        'totalNet',
    ];

    /**
     * Taxable portions added to the `totalGross`.
     *
     * Calculated from the [TaxRates](ctp:api:type:TaxRate).
     */
    public \CommercetoolsSDK\Collections\TaxPortionDraftArray $taxPortions;
    public \CommercetoolsSDK\DTOs\Money $totalGross;
    public \CommercetoolsSDK\DTOs\Money $totalNet;
    public \CommercetoolsSDK\DTOs\TypedMoneyDraft $totalTax;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'taxPortions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->taxPortions = new \CommercetoolsSDK\Collections\TaxPortionDraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\TaxPortionDraft::class)) : parent::assignMember($name, $value),
            'totalGross' => $value instanceof \stdClass ? $this->totalGross = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'totalNet' => $value instanceof \stdClass ? $this->totalNet = new \CommercetoolsSDK\DTOs\Money($value) : parent::assignMember($name, $value),
            'totalTax' => $value instanceof \stdClass ? $this->totalTax = new \CommercetoolsSDK\DTOs\TypedMoneyDraft($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
