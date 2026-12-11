<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\External;

/**
 * Controls calculation of taxed prices for Line Items, Custom Line Items, and Shipping Methods as explained in [Cart tax calculation](ctp:api:type:CartTaxCalculation).
 */
final class TaxRateDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'country',
        'name',
    ];

    protected const array VALIDATION = [
        'amount' => [
            'minimum' => 0,
            'maximum' => 1,
        ],
    ];

    /**
     * Percentage in the range of 0-1.
     *
     * - If no `subRates` are specified, a value must be defined.
     * - If `subRates` are specified, this can be omitted or its value must be the sum of all `subRates` amounts.
     */
    public float $amount {
        set {
            $this->assigning('amount', $value);
            $this->amount = $value;
        }
    }
    /**
     * Two-digit country code as per [ISO 3166-1 alpha-2](https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2).
     */
    public string $country;
    /**
     * - If set to `false`, the related price is considered the net price and the provided `amount` is applied to calculate the gross price.
     * - If set to `true`, the related price is considered the gross price, and the provided `amount` is applied to calculate the net price.
     */
    public bool $includedInPrice;
    /**
     * Name of the Tax Rate.
     */
    public string $name;
    /**
     * State within the specified country.
     */
    public string $state;
    /**
     * Used when the total tax is a combination of multiple taxes (for example, local, state/provincial, and/or federal taxes). The total of all subrates must equal the TaxRate `amount`.
     * These subrates are used to calculate the `taxPortions` field of a [Cart](ctp:api:type:Cart) or [Order](ctp:api:type:Order) and the `taxedPrice` field of [LineItems](ctp:api:type:LineItem), [CustomLineItems](ctp:api:type:CustomLineItem), and [ShippingInfos](ctp:api:type:ShippingInfo).
     */
    public \CommercetoolsSDK\Collections\SubRateArray $subRates;
    /**
     * Determines whether the `taxRoundingMode` of the Cart or Order is applied to the net price or the tax amount when `includedInPrice` is `true`. The field is ignored if `includedInPrice` is `false`.
     */
    public \CommercetoolsSDK\Enums\TaxRoundingTargetEnum $taxRoundingTarget;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_float($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'includedInPrice' => is_bool($value) ? $this->includedInPrice = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = $value : parent::assignMember($name, $value),
            'subRates' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->subRates = new \CommercetoolsSDK\Collections\SubRateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\SubRate::class)) : parent::assignMember($name, $value),
            'taxRoundingTarget' => is_string($value) ? $this->taxRoundingTarget = \CommercetoolsSDK\Enums\TaxRoundingTargetEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
