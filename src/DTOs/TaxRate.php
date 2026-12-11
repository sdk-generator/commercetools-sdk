<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class TaxRate extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'amount',
        'country',
        'includedInPrice',
        'name',
    ];

    protected const array VALIDATION = [
        'amount' => [
            'minimum' => 0,
            'maximum' => 1,
        ],
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    /**
     * Tax rate. If subrates are used, the amount is the sum of all rates in `subRates`.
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
     * Present if the TaxRate is part of a [TaxCategory](ctp:api:type:TaxCategory).
     * Absent for external TaxRates in [LineItem](ctp:api:type:LineItem), [CustomLineItem](ctp:api:type:CustomLineItem), and [ShippingInfo](ctp:api:type:ShippingInfo).
     */
    public string $id;
    /**
     * Whether tax is included in [Embedded Prices](ctp:api:type:Price) or [Standalone Prices](ctp:api:type:StandalonePrice), and the `taxedPrice` is present on [LineItems](ctp:api:type:LineItem). In this case, the `totalNet` price on [TaxedPrice](ctp:api:type:TaxedPrice) includes the TaxRate.
     */
    public bool $includedInPrice;
    /**
     * User-defined identifier of the TaxRate. Unique within the TaxCategory containing it.
     * Present when set using [TaxRateDraft](ctp:api:type:TaxRateDraft). Not available for external TaxRates created using [ExternalTaxRateDraft](ctp:api:type:ExternalTaxRateDraft).
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Name of the TaxRate.
     */
    public string $name;
    /**
     * State within the country, such as Texas in the United States.
     * The value is case-sensitive and must use the same casing as the `state` value in the Cart `shippingAddress`.
     *
     * A TaxRate whose `state` is omitted does **not** act as a wildcard: it only matches a Cart whose `shippingAddress` also has no `state` value. To apply the same rate across states, either define an individual TaxRate for each state, or use the `region` field or a Custom Field on the shipping address as described in [Address matching](/learning-model-your-business-structure/model-your-taxes/tax-categories-and-tax-rates#address-matching).
     */
    public string $state;
    /**
     * Used when the total tax is a combination of multiple taxes (for example, local, state/provincial, and/or federal taxes). The total of all subrates must equal the TaxRate `amount`.
     * These subrates are used to calculate the `taxPortions` field of a [Cart](ctp:api:type:Cart) or [Order](ctp:api:type:Order) and the `taxedPrice` field of [LineItems](ctp:api:type:LineItem), [CustomLineItems](ctp:api:type:CustomLineItem), and [ShippingInfos](ctp:api:type:ShippingInfo).
     */
    public \CommercetoolsSDK\Collections\SubRateArray $subRates;
    /**
     * Determines which of the net price and the tax amount the `taxRoundingMode` of the Cart or Order is applied to, when this TaxRate is included in the price. Ignored if `includedInPrice` is `false`.
     *
     * Always returned by the API. Can be omitted when a TaxRate is supplied as input, such as in [OrderImportDraft](ctp:api:type:OrderImportDraft), and then defaults to `Net`.
     */
    public \CommercetoolsSDK\Enums\TaxRoundingTargetEnum $taxRoundingTarget;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_float($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'country' => is_string($value) ? $this->country = $value : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'includedInPrice' => is_bool($value) ? $this->includedInPrice = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            'state' => is_string($value) ? $this->state = $value : parent::assignMember($name, $value),
            'subRates' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->subRates = new \CommercetoolsSDK\Collections\SubRateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\SubRate::class)) : parent::assignMember($name, $value),
            'taxRoundingTarget' => is_string($value) ? $this->taxRoundingTarget = \CommercetoolsSDK\Enums\TaxRoundingTargetEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
