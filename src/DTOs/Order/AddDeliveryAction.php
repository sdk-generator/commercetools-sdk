<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class AddDeliveryAction extends \CommercetoolsSDK\DTOs\Order\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Base\Address $address;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * `key` of an existing [Delivery](ctp:api:type:Delivery).
     */
    public string $deliveryKey;
    /**
     * Line Items or Custom Line Items to be included in the Delivery.
     */
    public \CommercetoolsSDK\Collections\Delivery\ItemArray $items;
    /**
     * Parcels of the Delivery.
     *
     * If provided, this update action produces the [Parcel Added To Delivery](ctp:api:type:ParcelAddedToDeliveryMessage) Message.
     */
    public \CommercetoolsSDK\Collections\Parcel\DraftArray $parcels;
    /**
     * `key` of the [ShippingMethod](ctp:api:type:ShippingMethod), required for `Multiple` [ShippingMode](ctp:api:type:ShippingMode).
     */
    public string $shippingKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'address' => $value instanceof \stdClass ? $this->address = new \CommercetoolsSDK\DTOs\Base\Address($value) : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'deliveryKey' => is_string($value) ? $this->deliveryKey = $value : parent::assignMember($name, $value),
            'items' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->items = new \CommercetoolsSDK\Collections\Delivery\ItemArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Delivery\Item::class)) : parent::assignMember($name, $value),
            'parcels' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->parcels = new \CommercetoolsSDK\Collections\Parcel\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Parcel\Draft::class)) : parent::assignMember($name, $value),
            'shippingKey' => is_string($value) ? $this->shippingKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
