<?php

declare(strict_types=1);

namespace CommercetoolsSDK\DTOs\Order;

final class ReturnShipmentStateChangedMessagePayload extends \CommercetoolsSDK\DTOs\Message\Payload
{
    public const array REQUIRED_FIELDS = [
        'returnItemId',
        'returnShipmentState',
        'type',
    ];

    /**
     * Unique identifier of the [ReturnItem](ctp:api:type:ReturnItem).
     */
    public string $returnItemId;
    public \CommercetoolsSDK\Enums\ReturnShipmentStateEnum $returnShipmentState;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'returnItemId' => is_string($value) ? $this->returnItemId = $value : parent::assignMember($name, $value),
            'returnShipmentState' => is_string($value) ? $this->returnShipmentState = \CommercetoolsSDK\Enums\ReturnShipmentStateEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
