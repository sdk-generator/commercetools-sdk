<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class AddParcelToDeliveryAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * `id` of an existing [Delivery](ctp:api:type:Delivery).
     *
     * Either `deliveryId` or `deliveryKey` must be provided.
     */
    public string $deliveryId;
    /**
     * `key` of an existing [Delivery](ctp:api:type:Delivery).
     *
     * Either `deliveryId` or `deliveryKey` must be provided.
     */
    public string $deliveryKey;
    /**
     * Value to set.
     */
    public \CommercetoolsSDK\Collections\Delivery\ItemArray $items;
    public \CommercetoolsSDK\DTOs\Parcel\Measurements $measurements;
    /**
     * `key` of an existing [Parcel](ctp:api:type:Parcel).
     */
    public string $parcelKey;
    public \CommercetoolsSDK\DTOs\TrackingData $trackingData;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'deliveryId' => is_string($value) ? $this->deliveryId = $value : parent::assignMember($name, $value),
            'deliveryKey' => is_string($value) ? $this->deliveryKey = $value : parent::assignMember($name, $value),
            'items' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->items = new \CommercetoolsSDK\Collections\Delivery\ItemArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Delivery\Item::class)) : parent::assignMember($name, $value),
            'measurements' => $value instanceof \stdClass ? $this->measurements = new \CommercetoolsSDK\DTOs\Parcel\Measurements($value) : parent::assignMember($name, $value),
            'parcelKey' => is_string($value) ? $this->parcelKey = $value : parent::assignMember($name, $value),
            'trackingData' => $value instanceof \stdClass ? $this->trackingData = new \CommercetoolsSDK\DTOs\TrackingData($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
