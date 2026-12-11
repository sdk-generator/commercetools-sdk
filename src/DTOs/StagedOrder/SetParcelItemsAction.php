<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetParcelItemsAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'items',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * Value to set.
     * Set to an empty array to remove any existing value.
     */
    public \CommercetoolsSDK\Collections\Delivery\ItemArray $items;
    /**
     * `id` of an existing [Parcel](ctp:api:type:Parcel).
     *
     * Either `parcelId` or `parcelKey` must be provided.
     */
    public string $parcelId;
    /**
     * `key` of an existing [Parcel](ctp:api:type:Parcel).
     *
     * Either `parcelId` or `parcelKey` must be provided.
     */
    public string $parcelKey;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'items' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->items = new \CommercetoolsSDK\Collections\Delivery\ItemArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Delivery\Item::class)) : parent::assignMember($name, $value),
            'parcelId' => is_string($value) ? $this->parcelId = $value : parent::assignMember($name, $value),
            'parcelKey' => is_string($value) ? $this->parcelKey = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
