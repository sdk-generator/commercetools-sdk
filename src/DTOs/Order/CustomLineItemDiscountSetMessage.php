<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class CustomLineItemDiscountSetMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'customLineItemId',
        'discountedPricePerQuantity',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Unique identifier for the [Custom Line Item](ctp:api:type:CustomLineItem).
     */
    public string $customLineItemId;
    /**
     * User-defined unique identifier of the [Custom Line Item](ctp:api:type:CustomLineItem).
     */
    public string $customLineItemKey;
    /**
     * Array of [DiscountedLineItemPriceForQuantity](ctp:api:type:DiscountedLineItemPriceForQuantity) after the Discount recalculation.
     */
    public \CommercetoolsSDK\Collections\Discounted\LineItemPriceForQuantityArray $discountedPricePerQuantity;
    public \CommercetoolsSDK\DTOs\Taxed\ItemPrice $taxedPrice;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customLineItemId' => is_string($value) ? $this->customLineItemId = $value : parent::assignMember($name, $value),
            'customLineItemKey' => is_string($value) ? $this->customLineItemKey = $value : parent::assignMember($name, $value),
            'discountedPricePerQuantity' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->discountedPricePerQuantity = new \CommercetoolsSDK\Collections\Discounted\LineItemPriceForQuantityArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Discounted\LineItemPriceForQuantity::class)) : parent::assignMember($name, $value),
            'taxedPrice' => $value instanceof \stdClass ? $this->taxedPrice = new \CommercetoolsSDK\DTOs\Taxed\ItemPrice($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
