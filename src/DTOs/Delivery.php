<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs;

/**
 * Contains information on how items are shipped to Customers, for example, a delivery note.
 */
final class Delivery extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'items',
        'parcels',
    ];

    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    public \CommercetoolsSDK\DTOs\Address $address;
    /**
     * Date and time (UTC) the Delivery was created.
     * Format: date-time
     */
    public string $createdAt;
    public \CommercetoolsSDK\DTOs\Custom\Fields $custom;
    /**
     * Unique identifier of the Delivery.
     */
    public string $id;
    /**
     * Line Items or Custom Line Items that are delivered.
     */
    public \CommercetoolsSDK\Collections\Delivery\ItemArray $items;
    /**
     * User-defined identifier of the Delivery. Unique among Deliveries in the Order.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Information regarding the appearance, content, and shipment of a Parcel.
     */
    public \CommercetoolsSDK\Collections\ParcelArray $parcels;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'createdAt' => is_string($value) ? $this->createdAt = $value : parent::assignMember($name, $value),
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\Fields($value) : parent::assignMember($name, $value),
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'items' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->items = new \CommercetoolsSDK\Collections\Delivery\ItemArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Delivery\Item::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'parcels' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->parcels = new \CommercetoolsSDK\Collections\ParcelArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Parcel::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
