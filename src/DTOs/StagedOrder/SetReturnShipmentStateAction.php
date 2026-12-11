<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class SetReturnShipmentStateAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'shipmentState',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    /**
     * `id` of the [ReturnItem](ctp:api:type:ReturnItem) to update. Either `returnItemId` or `returnItemKey` is required.
     */
    public string $returnItemId;
    /**
     * `key` of the [ReturnItem](ctp:api:type:ReturnItem) to update. Either `returnItemId` or `returnItemKey` is required.
     */
    public string $returnItemKey;
    public \CommercetoolsSDK\Enums\ReturnShipmentStateEnum $shipmentState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'returnItemId' => is_string($value) ? $this->returnItemId = $value : parent::assignMember($name, $value),
            'returnItemKey' => is_string($value) ? $this->returnItemKey = $value : parent::assignMember($name, $value),
            'shipmentState' => is_string($value) ? $this->shipmentState = \CommercetoolsSDK\Enums\ReturnShipmentStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
