<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

final class ReturnItemDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'quantity',
        'shipmentState',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    /**
     * User-defined description for the return.
     */
    public string $comment;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * `id` of the [CustomLineItem](ctp:api:type:CustomLineItem) to return.
     *
     *  Required if Custom Line Items are returned, to create a [CustomLineItemReturnItem](ctp:api:type:CustomLineItemReturnItem).
     */
    public string $customLineItemId;
    /**
     * User-defined identifier of the Return Item. Must be unique among Return Items in the Order.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * `id` of the [LineItem](ctp:api:type:LineItem) to return.
     *
     *  Required if Line Items are returned, to create a [LineItemReturnItem](ctp:api:type:LineItemReturnItem).
     */
    public string $lineItemId;
    /**
     * Quantity of Line Items or Custom Line Items to return.
     * Format: int64
     */
    public int $quantity;
    public \CommercetoolsSDK\Enums\ReturnShipmentStateEnum $shipmentState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'comment' => is_string($value) ? $this->comment = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'customLineItemId' => is_string($value) ? $this->customLineItemId = $value : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'lineItemId' => is_string($value) ? $this->lineItemId = $value : parent::assignMember($name, $value),
            'quantity' => is_int($value) ? $this->quantity = $value : parent::assignMember($name, $value),
            'shipmentState' => is_string($value) ? $this->shipmentState = \CommercetoolsSDK\Enums\ReturnShipmentStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
