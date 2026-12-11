<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Delivery;

final class Draft extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'key' => [
            'minLength' => 2,
            'maxLength' => 256,
            'pattern' => '^[a-zA-Z0-9_-]',
        ],
    ];

    public \CommercetoolsSDK\DTOs\AddressDraft $address;
    public \CommercetoolsSDK\DTOs\Custom\FieldsDraft $custom;
    /**
     * Line Items or Custom Line Items to deliver.
     * It can also be specified individually for each [Parcel](ctp:api:type:Parcel).
     */
    public \CommercetoolsSDK\Collections\Delivery\ItemArray $items;
    /**
     * User-defined identifier of the Delivery. Must be unique among Deliveries in the Order.
     */
    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    /**
     * Information regarding the appearance, content, and shipment of a parcel.
     */
    public \CommercetoolsSDK\Collections\Parcel\DraftArray $parcels;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'custom' => $value instanceof \stdClass ? $this->custom = new \CommercetoolsSDK\DTOs\Custom\FieldsDraft($value) : parent::assignMember($name, $value),
            'items' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->items = new \CommercetoolsSDK\Collections\Delivery\ItemArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Delivery\Item::class)) : parent::assignMember($name, $value),
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            'parcels' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->parcels = new \CommercetoolsSDK\Collections\Parcel\DraftArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Parcel\Draft::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
