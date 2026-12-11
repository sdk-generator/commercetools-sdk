<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Taxed;

final class ItemPrice extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'taxPortions',
        'totalGross',
        'totalNet',
    ];

    /**
     * Taxable portions added to the total net price.
     *
     * Calculated from the [TaxRates](ctp:api:type:TaxRate).
     */
    public \CommercetoolsSDK\Collections\TaxPortionArray $taxPortions;
    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $totalGross;
    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $totalNet;
    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $totalTax;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'taxPortions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->taxPortions = new \CommercetoolsSDK\Collections\TaxPortionArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\TaxPortion::class)) : parent::assignMember($name, $value),
            'totalGross' => $value instanceof \stdClass ? $this->totalGross = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            'totalNet' => $value instanceof \stdClass ? $this->totalNet = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            'totalTax' => $value instanceof \stdClass ? $this->totalTax = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
