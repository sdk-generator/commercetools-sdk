<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Custom;

/**
 * A generic item that can be added to the Cart but is not bound to a Product that can be used for discounts (negative money), vouchers, complex cart rules, additional services, or fees.
 * You control the lifecycle of this item.
 */
final class LineItem extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'discountedPricePerQuantity',
        'id',
        'money',
        'name',
        'perMethodTaxRate',
        'priceMode',
        'quantity',
        'slug',
        'state',
        'taxedPricePortions',
        'totalPrice',
    ];

    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * Discounted price of a single quantity of the Custom Line Item.
     */
    public \CommercetoolsSDK\Collections\Discounted\LineItemPriceForQuantityArray $discountedPricePerQuantity;
    /**
     * Unique identifier of the Custom Line Item.
     */
    public string $id;
    /**
     * User-defined identifier of the Custom Line Item. Unique among Custom Line Items in the Cart or Order.
     */
    public string $key;
    public \CommercetoolsSDK\DTOs\TypedMoney $money;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Tax Rate per Shipping Method for a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode). For a Cart with `Platform` [TaxMode](ctp:api:type:TaxMode) it is automatically set after the [Shipping Method is added](ctp:api:type:CartAddShippingMethodAction).
     * For a Cart with `External` [TaxMode](ctp:api:type:TaxMode), the Tax Rate must be set with [ExternalTaxRateDraft](ctp:api:type:ExternalTaxRateDraft).
     */
    public \CommercetoolsSDK\Collections\Method\TaxRateArray $perMethodTaxRate;
    public \CommercetoolsSDK\Enums\LineItemPriceModeEnum $priceMode;
    /**
     * Number of Custom Line Items in the [Cart](ctp:api:type:Cart) or [Order](ctp:api:type:Order).
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\DTOs\Custom\LineItemRecurrenceInfo $recurrenceInfo;
    public \CommercetoolsSDK\DTOs\ItemShipping\Details $shippingDetails;
    /**
     * User-defined identifier used in a deep-link URL for the Custom Line Item.
     * It matches the pattern `[a-zA-Z0-9_-]{2,256}`.
     */
    public string $slug;
    /**
     * Tracks specific quantities of the Custom Line Item within a given State. When a Custom Line Item is added to a Cart, its full quantity is set to the built-in "Initial" state. State transitions for Custom Line Items are managed on the [Order](ctp:api:type:Order).
     */
    public \CommercetoolsSDK\Collections\ItemStateArray $state;
    public \CommercetoolsSDK\DTOs\TaxCategory\Reference $taxCategory;
    public \CommercetoolsSDK\DTOs\TaxRate $taxRate;
    public \CommercetoolsSDK\DTOs\Taxed\ItemPrice $taxedPrice;
    /**
     * Total taxed prices based on the quantity of the Custom Line Item assigned to each [Shipping Method](ctp:api:type:ShippingMethod). Only applicable for Carts with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     * Automatically set after `perMethodTaxRate` is set.
     */
    public \CommercetoolsSDK\Collections\Method\TaxedPriceArray $taxedPricePortions;
    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $totalPrice;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'discountedPricePerQuantity' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->discountedPricePerQuantity = new \CommercetoolsSDK\Collections\Discounted\LineItemPriceForQuantityArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Discounted\LineItemPriceForQuantity::class)) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'perMethodTaxRate' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->perMethodTaxRate = new \CommercetoolsSDK\Collections\Method\TaxRateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Method\TaxRate::class)) : parent::assignMember($name, $value),
            'priceMode' => is_string($value) ? $this->priceMode = \CommercetoolsSDK\Enums\LineItemPriceModeEnum::from($value) : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'recurrenceInfo' => $value instanceof \stdClass ? $this->recurrenceInfo = new \CommercetoolsSDK\DTOs\Custom\LineItemRecurrenceInfo($value) : parent::assignMember($name, $value),
            'shippingDetails' => $value instanceof \stdClass ? $this->shippingDetails = new \CommercetoolsSDK\DTOs\ItemShipping\Details($value) : parent::assignMember($name, $value),
            'slug' => is_string($value) ? $this->slug = $value : parent::assignMember($name, $value),
            'state' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->state = new \CommercetoolsSDK\Collections\ItemStateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ItemState::class)) : parent::assignMember($name, $value),
            'taxRate' => $value instanceof \stdClass ? $this->taxRate = new \CommercetoolsSDK\DTOs\TaxRate($value) : parent::assignMember($name, $value),
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\ItemPrice($value) : parent::assignMember($name, $value),
            'taxedPricePortions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->taxedPricePortions = new \CommercetoolsSDK\Collections\Method\TaxedPriceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Method\TaxedPrice::class)) : parent::assignMember($name, $value),
            'totalPrice' => $value instanceof \stdClass ? $this->totalPrice = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
