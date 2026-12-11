<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Information regarding the appearance, content, and shipment of a Parcel.
 */
final class Parcel extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    /**
     * Date and time (UTC) the Parcel was created.
     * Format: date-time
     */
    public string $createdAt;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * Unique identifier of the Parcel.
     */
    public string $id;
    /**
     * Line Items or Custom Line Items delivered in this Parcel.
     */
    public \CommercetoolsSDK\Collections\Delivery\ItemArray $items;
    /**
     * User-defined unique identifier of the Parcel.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \CommercetoolsSDK\DTOs\Parcel\Measurements $measurements;
    public \CommercetoolsSDK\DTOs\TrackingData $trackingData;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'items' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->items = new \CommercetoolsSDK\Collections\Delivery\ItemArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Delivery\Item::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'measurements' => $value instanceof \stdClass ? $this->measurements = new \CommercetoolsSDK\DTOs\Parcel\Measurements($value) : parent::assignMember($name, $value),
            'trackingData' => $value instanceof \stdClass ? $this->trackingData = new \CommercetoolsSDK\DTOs\TrackingData($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
