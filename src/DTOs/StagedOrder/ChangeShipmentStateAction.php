<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\StagedOrder;

final class ChangeShipmentStateAction extends \CommercetoolsSDK\DTOs\StagedOrder\UpdateAction
{
    public const array REQUIRED_FIELDS = [
        'action',
        'shipmentState',
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \CommercetoolsSDK\Enums\ShipmentStateEnum $shipmentState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shipmentState' => is_string($value) ? $this->shipmentState = \CommercetoolsSDK\Enums\ShipmentStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
