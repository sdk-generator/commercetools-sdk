<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class ShipmentStateChangedMessage extends \CommercetoolsSDK\DTOs\Message
{
    public const array REQUIRED_FIELDS = [
        'createdAt',
        'id',
        'lastModifiedAt',
        'resource',
        'resourceVersion',
        'sequenceNumber',
        'shipmentState',
        'type',
        'version',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\ShipmentStateEnum $oldShipmentState;
    public \CommercetoolsSDK\Enums\ShipmentStateEnum $shipmentState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'oldShipmentState' => is_string($value) ? $this->oldShipmentState = \CommercetoolsSDK\Enums\ShipmentStateEnum::from($value) : parent::assignMember($name, $value),
            'shipmentState' => is_string($value) ? $this->shipmentState = \CommercetoolsSDK\Enums\ShipmentStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
