<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * The representation of a [Line Item](/api/carts-orders-overview#line-items) in a [Cart](ctp:api:type:Cart) or in an [Order](ctp:api:type:Order).
 */
final class LineItem extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'discountedPricePerQuantity',
        'id',
        'lineItemMode',
        'name',
        'perMethodTaxRate',
        'price',
        'priceMode',
        'productId',
        'productType',
        'quantity',
        'state',
        'taxedPricePortions',
        'totalPrice',
        'variant',
    ];

    /**
     * Date and time (UTC) the Line Item was added to the Cart.
     * Format: date-time
     */
    public string $addedAt;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * Discounted price of a single quantity of the Line Item.
     */
    public \CommercetoolsSDK\Collections\Discounted\LineItemPriceForQuantityArray $discountedPricePerQuantity;
    public \CommercetoolsSDK\DTOs\Channel\Reference $distributionChannel;
    /**
     * Unique identifier of the LineItem.
     */
    public string $id;
    public \CommercetoolsSDK\Enums\InventoryModeEnum $inventoryMode;
    /**
     * User-defined identifier of the LineItem. Unique among LineItems in the Cart or Order.
     */
    public string $key;
    /**
     * Date and time (UTC) the Line Item was last updated.
     * Format: date-time
     */
    public string $lastModifiedAt;
    /**
     * Indicates how the Line Item is added to the Cart.
     */
    public \CommercetoolsSDK\Enums\ModeEnum $lineItemMode;
    public \CommercetoolsSDK\DTOs\LocalizedString $name;
    /**
     * Tax Rate per Shipping Method for a Cart with `Multiple` [ShippingMode](ctp:api:type:ShippingMode). For a Cart with `Platform` [TaxMode](ctp:api:type:TaxMode) it is automatically set after the [Shipping Method is added](ctp:api:type:CartAddShippingMethodAction).
     * For a Cart with `External` [TaxMode](ctp:api:type:TaxMode), the Tax Rate must be set with [ExternalTaxRateDraft](ctp:api:type:ExternalTaxRateDraft).
     */
    public \CommercetoolsSDK\Collections\Method\TaxRateArray $perMethodTaxRate;
    public \CommercetoolsSDK\DTOs\Price $price;
    public \CommercetoolsSDK\Enums\PriceMode\LineEnum $priceMode;
    /**
     * `id` of the [Product](ctp:api:type:Product) the Line Item is based on.
     */
    public string $productId;
    /**
     * `key` of the [Product](ctp:api:type:Product).
     *
     * This field is only present on:
     *
     * - Line Items in a [Cart](ctp:api:type:Cart) when the `key` is available on that specific Product at the time the LineItem was created or updated on the Cart.
     * - Line Items in an [Order](ctp:api:type:Order) when the `key` is available on the specific Product at the time the Order was created from the Cart.
     *
     * Present on resources created or updated after 3 December 2021.
     */
    public string $productKey;
    public \CommercetoolsSDK\DTOs\LocalizedString $productSlug;
    public \CommercetoolsSDK\DTOs\Product\TypeReference $productType;
    /**
     * Quantity of the Product Variant present in the [Cart](ctp:api:type:Cart) or [Order](ctp:api:type:Order).
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\DTOs\LineItem\RecurrenceInfo $recurrenceInfo;
    public \CommercetoolsSDK\DTOs\ReservationReference $reservation;
    public \CommercetoolsSDK\DTOs\ItemShipping\Details $shippingDetails;
    /**
     * Tracks specific quantities of the Line Item within a given State. When a Line Item is added to a Cart, its full quantity is set to the built-in "Initial" state. State transitions for Line Items are managed on the [Order](ctp:api:type:Order).
     */
    public \CommercetoolsSDK\Collections\ItemStateArray $state;
    public \CommercetoolsSDK\DTOs\Channel\Reference $supplyChannel;
    public \CommercetoolsSDK\DTOs\TaxRate $taxRate;
    public \CommercetoolsSDK\DTOs\Taxed\ItemPrice $taxedPrice;
    /**
     * Total taxed prices based on the quantity of Line Item assigned to each [Shipping Method](ctp:api:type:ShippingMethod). Only applicable for Carts with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     * Automatically set after `perMethodTaxRate` is set.
     */
    public \CommercetoolsSDK\Collections\Method\TaxedPriceArray $taxedPricePortions;
    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $totalPrice;
    public \CommercetoolsSDK\DTOs\Product\Variant $variant;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'addedAt' => is_string($value) ? $this->addedAt = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'discountedPricePerQuantity' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->discountedPricePerQuantity = new \CommercetoolsSDK\Collections\Discounted\LineItemPriceForQuantityArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Discounted\LineItemPriceForQuantity::class)) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'inventoryMode' => is_string($value) ? $this->inventoryMode = \CommercetoolsSDK\Enums\InventoryModeEnum::from($value) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'lastModifiedAt' => is_string($value) ? $this->lastModifiedAt = $value : parent::assignMember($name, $value),
            'lineItemMode' => is_string($value) ? $this->lineItemMode = \CommercetoolsSDK\Enums\ModeEnum::from($value) : parent::assignMember($name, $value),
            'perMethodTaxRate' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->perMethodTaxRate = new \CommercetoolsSDK\Collections\Method\TaxRateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Method\TaxRate::class)) : parent::assignMember($name, $value),
            'price' => $value instanceof \stdClass ? $this->price = new \CommercetoolsSDK\DTOs\Price($value) : parent::assignMember($name, $value),
            'priceMode' => is_string($value) ? $this->priceMode = \CommercetoolsSDK\Enums\PriceMode\LineEnum::from($value) : parent::assignMember($name, $value),
            'productId' => is_string($value) ? $this->productId = $value : parent::assignMember($name, $value),
            'productKey' => is_string($value) ? $this->productKey = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'recurrenceInfo' => $value instanceof \stdClass ? $this->recurrenceInfo = new \CommercetoolsSDK\DTOs\LineItem\RecurrenceInfo($value) : parent::assignMember($name, $value),
            'shippingDetails' => $value instanceof \stdClass ? $this->shippingDetails = new \CommercetoolsSDK\DTOs\ItemShipping\Details($value) : parent::assignMember($name, $value),
            'state' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->state = new \CommercetoolsSDK\Collections\ItemStateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ItemState::class)) : parent::assignMember($name, $value),
            'taxRate' => $value instanceof \stdClass ? $this->taxRate = new \CommercetoolsSDK\DTOs\TaxRate($value) : parent::assignMember($name, $value),
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\ItemPrice($value) : parent::assignMember($name, $value),
            'taxedPricePortions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->taxedPricePortions = new \CommercetoolsSDK\Collections\Method\TaxedPriceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Method\TaxedPrice::class)) : parent::assignMember($name, $value),
            'totalPrice' => $value instanceof \stdClass ? $this->totalPrice = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            'variant' => $value instanceof \stdClass ? $this->variant = new \CommercetoolsSDK\DTOs\Product\Variant($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
