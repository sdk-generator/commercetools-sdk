<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class FromCartDraft extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'version',
    ];

    public \CommercetoolsSDK\DTOs\Cart\ResourceIdentifier $cart;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * `id` of the [Cart](ctp:api:type:Cart) used to create the Order.
     */
    public string $id;
    /**
     * User-defined identifier for the Order that is unique across a Project.
     * Once set, the value cannot be changed.
     */
    public string $orderNumber;
    /**
     * Current status for the Order.
     */
    public \CommercetoolsSDK\Enums\State\OrderEnum $orderState;
    public \CommercetoolsSDK\Enums\State\PaymentEnum $paymentState;
    /**
     * User-defined identifier for a purchase order.
     *
     * It is typically set by the [Buyer](ctp:api:type:Buyer) or Merchant to track the purchase order during the [quote and order flow](/api/quotes-overview#intended-workflow).
     *
     * If not provided, the `purchaseOrderNumber` from the referenced [Cart](ctp:api:type:Cart) is used.
     */
    public string $purchaseOrderNumber;
    public \CommercetoolsSDK\Enums\ShipmentStateEnum $shipmentState;
    public \CommercetoolsSDK\DTOs\State\ResourceIdentifier $state;
    /**
     * `version` of the [Cart](ctp:api:type:Cart) from which the Order is created.
     * Format: int64
     */
    public int $version;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'orderNumber' => is_string($value) ? $this->orderNumber = $value : parent::assignMember($name, $value),
            'orderState' => is_string($value) ? $this->orderState = \CommercetoolsSDK\Enums\State\OrderEnum::from($value) : parent::assignMember($name, $value),
            'paymentState' => is_string($value) ? $this->paymentState = \CommercetoolsSDK\Enums\State\PaymentEnum::from($value) : parent::assignMember($name, $value),
            'purchaseOrderNumber' => is_string($value) ? $this->purchaseOrderNumber = $value : parent::assignMember($name, $value),
            'shipmentState' => is_string($value) ? $this->shipmentState = \CommercetoolsSDK\Enums\ShipmentStateEnum::from($value) : parent::assignMember($name, $value),
            'version' => is_int($value) ? $this->version = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
