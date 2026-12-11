<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class LineItemRemovedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'lineItemId',
        'newQuantity',
        'newState',
        'newTotalPrice',
        'removedQuantity',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Unique identifier of the [Line Item](ctp:api:type:LineItem).
     */
    public string $lineItemId;
    /**
     * User-defined identifier of the LineItem. Unique among LineItems in the Order.
     */
    public string $lineItemKey;
    public \CommercetoolsSDK\DTOs\Price $newPrice;
    /**
     * [Line Item](ctp:api:type:LineItem) quantity after the [Remove LineItem](ctp:api:type:StagedOrderRemoveLineItemAction) update action.
     * Format: int64
     */
    public int $newQuantity;
    public \CommercetoolsSDK\DTOs\ItemShipping\Details $newShippingDetail;
    /**
     * [ItemStates](ctp:api:type:ItemState) after the [Remove LineItem](ctp:api:type:StagedOrderRemoveLineItemAction) update action.
     */
    public \CommercetoolsSDK\Collections\ItemStateArray $newState;
    public \CommercetoolsSDK\DTOs\Taxed\ItemPrice $newTaxedPrice;
    public \CommercetoolsSDK\DTOs\CentPrecisionMoney $newTotalPrice;
    /**
     * Quantity of [Line Items](ctp:api:type:LineItem) that were removed during the [Remove LineItem](ctp:api:type:StagedOrderRemoveLineItemAction) update action.
     * Format: int64
     */
    public int $removedQuantity;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'lineItemKey' => is_string($value) ? $this->lineItemKey = $value : parent::assignMember($name, $value),
            'newPrice' => $value instanceof \stdClass ? $this->newPrice = new \CommercetoolsSDK\DTOs\Price($value) : parent::assignMember($name, $value),
            'newQuantity' => is_int($value) ? $this->newQuantity = $value : parent::assignMember($name, $value),
            'newShippingDetail' => $value instanceof \stdClass ? $this->newShippingDetail = new \CommercetoolsSDK\DTOs\ItemShipping\Details($value) : parent::assignMember($name, $value),
            'newState' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->newState = new \CommercetoolsSDK\Collections\ItemStateArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\ItemState::class)) : parent::assignMember($name, $value),
            'newTaxedPrice' => $value instanceof \stdClass ? $this->newTaxedPrice = new \CommercetoolsSDK\DTOs\Taxed\ItemPrice($value) : parent::assignMember($name, $value),
            'newTotalPrice' => $value instanceof \stdClass ? $this->newTotalPrice = new \CommercetoolsSDK\DTOs\CentPrecisionMoney($value) : parent::assignMember($name, $value),
            'removedQuantity' => is_int($value) ? $this->removedQuantity = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
