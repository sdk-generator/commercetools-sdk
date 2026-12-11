<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetDeliveryItemsAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'items',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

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
     * Set to an empty array to remove any existing value.
     */
    public \CommercetoolsSDK\Collections\Delivery\ItemArray $items;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'deliveryId' => is_string($value) ? $this->deliveryId = $value : parent::assignMember($name, $value),
            'deliveryKey' => is_string($value) ? $this->deliveryKey = $value : parent::assignMember($name, $value),
            'items' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->items = new \CommercetoolsSDK\Collections\Delivery\ItemArray(\SDKGenerator\Runtime\Hydrator::models($value, \CommercetoolsSDK\DTOs\Delivery\Item::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
