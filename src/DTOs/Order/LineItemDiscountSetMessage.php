<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class LineItemDiscountSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'discountedPricePerQuantity',
        'id',
        'lastModifiedAt',
        'lineItemId',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'taxedPricePortions',
        'totalPrice',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Array of [DiscountedLineItemPriceForQuantity](ctp:api:type:DiscountedLineItemPriceForQuantity) after the Discount recalculation.
     */
    public \CommercetoolsSDK\Collections\Discounted\LineItemPriceForQuantityArray $discountedPricePerQuantity;
    /**
     * Unique identifier for the [Line Item](ctp:api:type:LineItem).
     */
    public string $lineItemId;
    /**
     * User-defined identifier of the LineItem. Unique among LineItems in the Order.
     */
    public string $lineItemKey;
    public \CommercetoolsSDK\DTOs\Taxed\ItemPrice $taxedPrice;
    /**
     * Total taxed prices based on the quantity of Line Item assigned to each [Shipping Method](ctp:api:type:ShippingMethod). Only applicable for Carts with `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     * Automatically set after `perMethodTaxRate` is set.
     */
    public \CommercetoolsSDK\Collections\Method\TaxedPriceArray $taxedPricePortions;
    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $totalPrice;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'discountedPricePerQuantity' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->discountedPricePerQuantity = new \CommercetoolsSDK\Collections\Discounted\LineItemPriceForQuantityArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Discounted\LineItemPriceForQuantity::class)) : parent::assignMember($name, $value),
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'lineItemKey' => is_string($value) ? $this->lineItemKey = $value : parent::assignMember($name, $value),
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\ItemPrice($value) : parent::assignMember($name, $value),
            'taxedPricePortions' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->taxedPricePortions = new \CommercetoolsSDK\Collections\Method\TaxedPriceArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Method\TaxedPrice::class)) : parent::assignMember($name, $value),
            'totalPrice' => $value instanceof \stdClass ? $this->totalPrice = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
